<?php
namespace App\Http\Controllers\Api\Web\Authentification;

use App\Http\Controllers\Api\BaseController;
use App\Models\User;
use App\Services\JwtAuthService;
use App\Services\OtpService;
use App\Services\TrustedDeviceService;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginController extends BaseController
{
    public function __construct(
        protected JwtAuthService $jwtAuthService,
        protected OtpService $otpService,
        protected TrustedDeviceService $trustedDeviceService
    ) {}

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'identifier' => ['required', 'string', 'max:150'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $identifier = mb_strtolower(trim($validated['identifier']));
        $rateLimitKey = 'login:' . hash('sha256', $identifier . '|' . $request->ip());
        $maxAttempts = (int) config('authentication.rate_limits.login_attempts', 5);
        $decaySeconds = (int) config('authentication.rate_limits.login_decay_seconds', 300);

        if (RateLimiter::tooManyAttempts($rateLimitKey, $maxAttempts)) {
            return $this->sendError(
                'Trop de tentatives. Veuillez réessayer plus tard.',
                ['retry_after' => RateLimiter::availableIn($rateLimitKey)],
                429
            );
        }

        $user = User::query()
            ->with('role')
            ->where(function ($query) use ($identifier) {
                $query->whereRaw('LOWER(email) = ?', [$identifier])
                    ->orWhereRaw('LOWER(username) = ?', [$identifier]);
            })
            ->first();

        if (
            !$user ||
            !$user->isActive() ||
            !Hash::check($validated['password'], $user->password)
        ) {
            RateLimiter::hit($rateLimitKey, $decaySeconds);

            return $this->sendError(
                'Identifiants incorrects ou compte indisponible.',
                [],
                401
            );
        }

        if (!$this->hasValidRole($user)) {
            return $this->sendError(
                'Votre compte ne possède pas de rôle actif. Contactez l’administration.',
                [],
                403
            );
        }

        RateLimiter::clear($rateLimitKey);

        $trustedDevice = $this->trustedDeviceService->findValidDevice(
            $user,
            $request
        );

        if ($trustedDevice) {
            $tokenData = $this->jwtAuthService->issue($user);

            return $this->sendResponse([
                ...$tokenData,
                'user' => $this->userData($user),
                'requires_otp' => false,
            ], 'Connexion réussie.');
        }

        $challengeToken = Str::random(64);

        $this->otpService->issue(
            $user->email,
            'login',
            $user,
            $request->ip()
        );

        Cache::put(
            $this->pendingLoginKey($challengeToken),
            [
                'user_id' => $user->getKey(),
                'email' => $user->email,
            ],
            now()->addMinutes(5)
        );

        return $this->sendResponse([
            'requires_otp' => true,
            'challenge_token' => $challengeToken,
            'expires_in' => 300,
            'email_hint' => $this->maskEmail($user->email),
        ], 'Un code de vérification a été envoyé à votre adresse e-mail.');
    }

    public function verifyOtp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'challenge_token' => ['required', 'string', 'size:64'],
            'code' => ['required', 'digits:6'],
            'remember_device' => ['sometimes', 'boolean'],
        ]);

        $cacheKey = $this->pendingLoginKey($validated['challenge_token']);

        try {
            return Cache::lock($cacheKey . ':verification-lock', 10)->block(5, function () use ($request, $validated, $cacheKey) {
                $pending = Cache::get($cacheKey);

                if (!$pending) {
                    return $this->sendError(
                        'Cette vérification a expiré. Veuillez recommencer la connexion.',
                        [],
                        422
                    );
                }

                $user = User::query()
                    ->with('role')
                    ->find($pending['user_id']);

                if (!$user || !$user->isActive() || !$this->hasValidRole($user)) {
                    Cache::forget($cacheKey);

                    return $this->sendError(
                        'Ce compte ne peut pas être authentifié.',
                        [],
                        403
                    );
                }

                $this->otpService->verify(
                    $pending['email'],
                    'login',
                    $validated['code']
                );

                $verifiedOtp = $this->otpService->consumeVerified(
                    $pending['email'],
                    'login'
                );

                if (!$verifiedOtp) {
                    throw ValidationException::withMessages([
                        'code' => ['Le code de vérification est invalide ou expiré.'],
                    ]);
                }

                Cache::forget($cacheKey);

                if ($request->boolean('remember_device')) {
                    $this->trustedDeviceService->trust($user, $request);
                }

                $tokenData = $this->jwtAuthService->issue($user);

                return $this->sendResponse([
                    ...$tokenData,
                    'user' => $this->userData($user),
                    'requires_otp' => false,
                ], 'Vérification réussie. Vous êtes connecté.');
            });
        } catch (LockTimeoutException $exception) {
            return $this->sendError(
                'Une vérification est déjà en cours. Veuillez réessayer.',
                [],
                409
            );
        }
    }

    public function resendOtp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'challenge_token' => ['required', 'string', 'size:64'],
        ]);

        $cacheKey = $this->pendingLoginKey($validated['challenge_token']);

        try {
            return Cache::lock($cacheKey . ':resend-lock', 10)->block(5, function () use ($request, $cacheKey) {
                $pending = Cache::get($cacheKey);

                if (!$pending) {
                    return $this->sendError(
                        'Cette vérification a expiré. Veuillez recommencer la connexion.',
                        [],
                        422
                    );
                }

                $user = User::query()
                    ->with('role')
                    ->find($pending['user_id']);

                if (!$user || !$user->isActive() || !$this->hasValidRole($user)) {
                    Cache::forget($cacheKey);

                    return $this->sendError(
                        'Ce compte ne peut pas être authentifié.',
                        [],
                        403
                    );
                }

                $this->otpService->issue(
                    $user->email,
                    'login',
                    $user,
                    $request->ip()
                );

                Cache::put(
                    $cacheKey,
                    $pending,
                    now()->addMinutes(5)
                );

                return $this->sendResponse(
                    [
                        'expires_in' => 300,
                        'email_hint' => $this->maskEmail($user->email),
                    ],
                    'Un nouveau code de vérification a été envoyé.'
                );
            });
        } catch (LockTimeoutException $exception) {
            return $this->sendError(
                'Une demande de renvoi est déjà en cours.',
                [],
                409
            );
        }
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user('api');

        if (!$user || !$user->isActive() || !$this->hasValidRole($user)) {
            return $this->sendError(
                'Authentification requise.',
                [],
                401
            );
        }

        $user->load('role', 'permissions');

        return $this->sendResponse([
            'user' => $this->userData($user),
        ], 'Informations utilisateur récupérées.');
    }

    public function refresh(Request $request): JsonResponse
    {
        $token = $this->jwtAuthService->getTokenFromRequest($request);

        if (!$token) {
            return $this->sendError(
                'Jeton d’authentification manquant.',
                [],
                401
            );
        }

        try {
            $tokenData = $this->jwtAuthService->refresh($token);
        } catch (\Illuminate\Auth\AuthenticationException $exception) {
            return $this->sendError(
                'Session invalide ou expirée. Veuillez vous reconnecter.',
                [],
                401
            );
        }

        $user = $this->jwtAuthService->authenticate(
            $tokenData['access_token']
        );

        if (!$user || !$this->hasValidRole($user)) {
            $this->jwtAuthService->invalidate($tokenData['access_token']);

            return $this->sendError(
                'Ce compte ne peut plus être authentifié.',
                [],
                403
            );
        }

        $user->load('role');

        return $this->sendResponse([
            ...$tokenData,
            'user' => $this->userData($user),
        ], 'Session renouvelée.');
    }

    public function logout(Request $request): JsonResponse
    {
        $token = $this->jwtAuthService->getTokenFromRequest($request);

        if ($token) {
            $this->jwtAuthService->invalidate($token);
        }

        return $this->sendResponse(
            null,
            'Déconnexion réussie.'
        );
    }

    protected function hasValidRole(User $user): bool
    {
        $user->loadMissing('role');

        return $user->role !== null && (bool) $user->role->is_active;
    }

    protected function userData(User $user): array
    {
        $user->loadMissing('role', 'permissions');

        return [
            'public_id' => $user->public_id,
            'first_name' => $user->first_name,
            'last_name' => $user->last_name,
            'full_name' => $user->full_name,
            'username' => $user->username,
            'email' => $user->email,
            'email_verified_at' => $user->email_verified_at,
            'role' => $user->role ? [
                'public_id' => $user->role->public_id,
                'name' => $user->role->name,
                'slug' => $user->role->slug,
            ] : null,
            'permissions' => $user->permissions
                ->where('is_active', true)
                ->pluck('slug')
                ->values()
                ->all(),
        ];
    }

    protected function pendingLoginKey(string $challengeToken): string
    {
        return 'auth:pending-login:' . hash('sha256', $challengeToken);
    }

    protected function maskEmail(string $email): string
    {
        [$name, $domain] = explode('@', $email, 2);

        $visible = mb_substr($name, 0, 2);
        $masked = $visible . str_repeat(
            '*',
            max(2, mb_strlen($name) - 2)
        );

        return $masked . '@' . $domain;
    }
}
