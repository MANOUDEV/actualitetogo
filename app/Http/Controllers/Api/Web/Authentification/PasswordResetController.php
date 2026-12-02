<?php
namespace App\Http\Controllers\Api\Web\Authentification;

use App\Http\Controllers\Api\BaseController;
use App\Models\User;
use App\Models\UserOtpCode;
use App\Services\OtpService;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class PasswordResetController extends BaseController
{
    public function __construct(
        protected OtpService $otpService
    ) {}

    public function forgotPassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
        ]);

        $email = mb_strtolower(trim($validated['email']));
        $lockKey = $this->emailLockKey($email);

        try {
            Cache::lock($lockKey, 15)->block(5, function () use ($email, $request) {
                $user = User::query()
                    ->whereRaw('LOWER(email) = ?', [$email])
                    ->where('is_active', true)
                    ->first();

                if (!$user) {
                    return;
                }

                try {
                    $this->otpService->issue(
                        $user->email,
                        'password_reset',
                        $user,
                        $request->ip()
                    );
                } catch (ValidationException $exception) {
                    report($exception);
                }
            });
        } catch (LockTimeoutException $exception) {
            return $this->sendError(
                'Une demande est déjà en cours. Veuillez réessayer.',
                [],
                409
            );
        }

        return $this->sendResponse(
            [
                'expires_in' => 300,
                'resend_after' => (int) config(
                    'authentication.otp.resend_delay_seconds',
                    60
                ),
            ],
            'Si cette adresse correspond à un compte actif, un code de vérification lui sera envoyé.'
        );
    }

    public function verifyPasswordResetOtp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'code' => ['required', 'digits:6'],
        ]);

        $email = mb_strtolower(trim($validated['email']));
        $lockKey = $this->emailLockKey($email);

        try {
            return Cache::lock($lockKey, 15)->block(5, function () use ($email, $validated) {
                $this->otpService->verify(
                    $email,
                    'password_reset',
                    $validated['code']
                );

                $verifiedOtp = UserOtpCode::query()
                    ->where('email', $email)
                    ->where('purpose', 'password_reset')
                    ->whereNotNull('verified_at')
                    ->whereNull('consumed_at')
                    ->latest('id')
                    ->first();

                if (!$verifiedOtp) {
                    throw ValidationException::withMessages([
                        'code' => [
                            'La vérification email est absente ou expirée.',
                        ],
                    ]);
                }

                $user = User::query()
                    ->whereKey($verifiedOtp->user_id)
                    ->whereRaw('LOWER(email) = ?', [$email])
                    ->first();

                if (!$user || !$user->isActive()) {
                    $this->otpService->consumeVerified(
                        $email,
                        'password_reset'
                    );

                    return $this->sendError(
                        'Ce compte ne peut pas être utilisé pour réinitialiser le mot de passe.',
                        [],
                        403
                    );
                }

                $resetToken = Str::random(64);
                $cacheKey = $this->passwordResetKey($resetToken);

                if (!Cache::put(
                    $cacheKey,
                    [
                        'user_id' => $user->getKey(),
                        'email' => $user->email,
                    ],
                    now()->addMinutes(10)
                )) {
                    throw new RuntimeException(
                        'Impossible de créer l’autorisation de réinitialisation.'
                    );
                }

                try {
                    $this->otpService->consumeVerified(
                        $email,
                        'password_reset'
                    );
                } catch (Throwable $exception) {
                    Cache::forget($cacheKey);

                    throw $exception;
                }

                return $this->sendResponse(
                    [
                        'reset_token' => $resetToken,
                        'expires_in' => 600,
                    ],
                    'Votre adresse email a été vérifiée. Vous pouvez maintenant définir un nouveau mot de passe.'
                );
            });
        } catch (LockTimeoutException $exception) {
            return $this->sendError(
                'Une vérification est déjà en cours. Veuillez réessayer.',
                [],
                409
            );
        }
    }

    public function resetPassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'reset_token' => ['required', 'string', 'size:64'],
            'password' => [
                'required',
                'string',
                'min:8',
                'max:255',
                'confirmed',
            ],
        ]);

        $cacheKey = $this->passwordResetKey(
            $validated['reset_token']
        );

        try {
            return Cache::lock($cacheKey . ':lock', 15)->block(5, function () use ($validated, $cacheKey) {
                $resetData = Cache::get($cacheKey);

                if (!$resetData) {
                    return $this->sendError(
                        'Votre autorisation de réinitialisation est invalide ou expirée. Veuillez recommencer.',
                        [],
                        422
                    );
                }

                DB::transaction(function () use ($resetData, $validated) {
                    $user = User::query()
                        ->lockForUpdate()
                        ->find($resetData['user_id']);

                    if (
                        !$user ||
                        !$user->isActive() ||
                        mb_strtolower($user->email) !== mb_strtolower($resetData['email'])
                    ) {
                        throw ValidationException::withMessages([
                            'reset_token' => [
                                'Ce compte ne peut pas être utilisé pour réinitialiser le mot de passe.',
                            ],
                        ]);
                    }

                    $user->password = $validated['password'];
                    $user->auth_token_version = (int) $user->auth_token_version + 1;
                    $user->save();

                    $user->trustedDevices()->delete();

                    $this->otpService->invalidate(
                        $user->email,
                        'password_reset'
                    );
                });

                Cache::forget($cacheKey);

                return $this->sendResponse(
                    null,
                    'Votre mot de passe a été réinitialisé avec succès. Veuillez vous reconnecter.'
                );
            });
        } catch (LockTimeoutException $exception) {
            return $this->sendError(
                'Une réinitialisation est déjà en cours. Veuillez réessayer.',
                [],
                409
            );
        }
    }

    protected function passwordResetKey(string $token): string
    {
        return 'auth:password-reset:' . hash('sha256', $token);
    }

    protected function emailLockKey(string $email): string
    {
        return 'auth:password-reset-email:' . hash('sha256', $email);
    }
}
