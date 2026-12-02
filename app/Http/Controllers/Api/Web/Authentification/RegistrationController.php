<?php
namespace App\Http\Controllers\Api\Web\Authentification;

use App\Http\Controllers\Api\BaseController;
use App\Models\Role;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RegistrationController extends BaseController
{
    private const OTP_PURPOSE = 'registration';
    private const PENDING_TTL = 600;

    public function __construct(
        protected OtpService $otpService
    ) {}

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'min:2', 'max:100'],
            'last_name' => ['required', 'string', 'min:2', 'max:100'],
            'username' => ['nullable', 'string', 'min:3', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'string', 'email:rfc', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:255', 'confirmed'],
        ]);

        $email = Str::lower(trim($validated['email']));

        return $this->withEmailLock($email, function () use ($validated, $email, $request) {
            if (User::where('email', $email)->exists()) {
                return $this->sendError(
                    'Cette adresse e-mail est déjà utilisée.',
                    [],
                    422
                );
            }

            $username = isset($validated['username']) && trim($validated['username']) !== ''
                ? trim($validated['username'])
                : null;

            if ($username !== null && User::where('username', $username)->exists()) {
                return $this->sendError(
                    'Ce nom d’utilisateur est déjà utilisé.',
                    [],
                    422
                );
            }

            $pendingRegistration = [
                'first_name' => trim($validated['first_name']),
                'last_name' => trim($validated['last_name']),
                'username' => $username,
                'email' => $email,
                'password' => Crypt::encryptString($validated['password']),
            ];

            Cache::put(
                $this->pendingRegistrationKey($email),
                $pendingRegistration,
                now()->addSeconds(self::PENDING_TTL)
            );

            try {
                $otp = $this->otpService->issue(
                    $email,
                    self::OTP_PURPOSE,
                    null,
                    $request->ip()
                );
            } catch (ValidationException $exception) {
                Cache::forget($this->pendingRegistrationKey($email));
                throw $exception;
            }

            if (!($otp['success'] ?? false)) {
                Cache::forget($this->pendingRegistrationKey($email));

                return $this->sendError(
                    $otp['message'] ?? 'Impossible d’envoyer le code de vérification.',
                    [],
                    422
                );
            }

            return $this->sendResponse([
                'email' => $email,
                'expires_in' => $otp['expires_in'] ?? null,
                'resend_after' => $otp['resend_after'] ?? null,
            ], 'Un code de vérification a été envoyé à votre adresse e-mail.');
        });
    }

    public function verifyOtp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
            'code' => ['required', 'string', 'digits:6'],
        ]);

        $email = Str::lower(trim($validated['email']));

        return $this->withEmailLock($email, function () use ($email, $validated) {
            $pendingRegistration = Cache::get(
                $this->pendingRegistrationKey($email)
            );

            if (!is_array($pendingRegistration)) {
                return $this->sendError(
                    'Votre demande d’inscription a expiré. Veuillez recommencer.',
                    [],
                    410
                );
            }

            if (User::where('email', $email)->exists()) {
                Cache::forget($this->pendingRegistrationKey($email));

                return $this->sendError(
                    'Cette adresse e-mail est déjà utilisée.',
                    [],
                    422
                );
            }

            if (!empty($pendingRegistration['username'])) {
                $usernameExists = User::where(
                    'username',
                    $pendingRegistration['username']
                )->exists();

                if ($usernameExists) {
                    Cache::forget($this->pendingRegistrationKey($email));

                    return $this->sendError(
                        'Ce nom d’utilisateur est déjà utilisé.',
                        [],
                        422
                    );
                }
            }

            $verification = $this->otpService->verify(
                $email,
                self::OTP_PURPOSE,
                $validated['code']
            );

            if (!($verification['success'] ?? false)) {
                return $this->sendError(
                    $verification['message'] ?? 'Le code de vérification est invalide.',
                    [],
                    422
                );
            }

            $role = Role::where('slug', 'visiteur')
                ->where('is_active', true)
                ->first();

            if (!$role) {
                return $this->sendError(
                    'Le rôle visiteur est introuvable ou inactif.',
                    [],
                    500
                );
            }

            $user = DB::transaction(function () use ($pendingRegistration, $email, $role) {
                $user = User::create([
                    'first_name' => $pendingRegistration['first_name'],
                    'last_name' => $pendingRegistration['last_name'],
                    'username' => $pendingRegistration['username'],
                    'email' => $email,
                    'password' => Crypt::decryptString($pendingRegistration['password']),
                    'role_id' => $role->id,
                    'is_active' => true,
                    'email_verified_at' => now(),
                    'registered_at' => now(),
                ]);

                $this->otpService->consumeVerified(
                    $email,
                    self::OTP_PURPOSE
                );

                return $user;
            });

            Cache::forget($this->pendingRegistrationKey($email));

            return $this->sendResponse([
                'user' => [
                    'public_id' => $user->public_id,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'username' => $user->username,
                    'email' => $user->email,
                    'role' => [
                        'name' => $role->name,
                        'slug' => $role->slug,
                    ],
                    'email_verified_at' => $user->email_verified_at,
                    'registered_at' => $user->registered_at,
                ],
            ], 'Votre compte a été créé avec succès.');
        });
    }

    public function resendOtp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
        ]);

        $email = Str::lower(trim($validated['email']));

        return $this->withEmailLock($email, function () use ($email, $request) {
            $pendingRegistration = Cache::get(
                $this->pendingRegistrationKey($email)
            );

            if (!is_array($pendingRegistration)) {
                return $this->sendError(
                    'Aucune demande d’inscription en attente pour cette adresse e-mail.',
                    [],
                    404
                );
            }

            try {
                $otp = $this->otpService->issue(
                    $email,
                    self::OTP_PURPOSE,
                    null,
                    $request->ip()
                );
            } catch (ValidationException $exception) {
                throw $exception;
            }

            if (!($otp['success'] ?? false)) {
                return $this->sendError(
                    $otp['message'] ?? 'Impossible de renvoyer le code de vérification.',
                    [],
                    422
                );
            }

            return $this->sendResponse([
                'email' => $email,
                'expires_in' => $otp['expires_in'] ?? null,
                'resend_after' => $otp['resend_after'] ?? null,
            ], 'Un nouveau code de vérification a été envoyé.');
        });
    }

    private function withEmailLock(string $email, callable $callback): JsonResponse
    {
        try {
            return Cache::lock($this->emailLockKey($email), 10)
                ->block(5, $callback);
        } catch (LockTimeoutException $exception) {
            return $this->sendError(
                'Une opération est déjà en cours pour cette adresse e-mail. Veuillez réessayer.',
                [],
                409
            );
        }
    }

    private function pendingRegistrationKey(string $email): string
    {
        return 'auth:pending-registration:' . hash('sha256', $email);
    }

    private function emailLockKey(string $email): string
    {
        return 'auth:registration-lock:' . hash('sha256', $email);
    }
}
