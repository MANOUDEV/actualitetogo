<?php
namespace App\Http\Controllers\Api\Web\Authentification;

use App\Http\Controllers\Api\BaseController;
use App\Services\JwtAuthService;
use App\Services\SocialAuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\AbstractProvider;
use Laravel\Socialite\Two\InvalidStateException;
use Throwable;

class SocialAuthController extends BaseController
{
    private const PROVIDERS = [
        'google',
        'facebook',
    ];

    private const STATE_TTL = 600;

    public function __construct(
        protected SocialAuthService $socialAuthService,
        protected JwtAuthService $jwtAuthService
    ) {}

    public function redirectToProvider(string $provider): RedirectResponse|JsonResponse
    {
        if (!$this->isSupportedProvider($provider)) {
            return $this->sendError(
                'Fournisseur de connexion non autorisé.',
                [],
                422
            );
        }

        $state = Str::random(64);

        Cache::put(
            $this->stateCacheKey($state),
            [
                'provider' => $provider,
                'created_at' => now()->timestamp,
            ],
            now()->addSeconds(self::STATE_TTL)
        );

        /** @var AbstractProvider $socialite */
        $socialite = Socialite::driver($provider);

        return $socialite
            ->stateless()
            ->with(['state' => $state])
            ->redirect();
    }

    public function handleProviderCallback(
        Request $request,
        string $provider
    ): JsonResponse {
        if (!$this->isSupportedProvider($provider)) {
            return $this->sendError(
                'Fournisseur de connexion non autorisé.',
                [],
                422
            );
        }

        $state = $request->query('state');

        if (!is_string($state) || $state === '') {
            return $this->sendError(
                'La vérification de sécurité de la connexion sociale a échoué.',
                [],
                401
            );
        }

        $stateData = Cache::pull($this->stateCacheKey($state));

        if (
            !is_array($stateData) ||
            ($stateData['provider'] ?? null) !== $provider
        ) {
            return $this->sendError(
                'La session de connexion sociale est invalide ou expirée. Veuillez recommencer.',
                [],
                401
            );
        }

        if ($request->has('error')) {
            return $this->sendError(
                'La connexion auprès du fournisseur a été annulée ou refusée.',
                [],
                401
            );
        }

        if (!$request->filled('code')) {
            return $this->sendError(
                'Le fournisseur n’a retourné aucun code d’autorisation.',
                [],
                401
            );
        }

        try {
            /** @var AbstractProvider $socialite */
            $socialite = Socialite::driver($provider);

            $providerUser = $socialite
                ->stateless()
                ->user();

            $user = $this->socialAuthService->resolveUser(
                $provider,
                $providerUser
            );

            if (!$user->isActive()) {
                return $this->sendError(
                    'Votre compte est désactivé.',
                    [],
                    403
                );
            }

            $tokenData = $this->jwtAuthService->issue($user);

            return $this->sendResponse([
                'access_token' => $tokenData['access_token'],
                'token_type' => $tokenData['token_type'],
                'expires_in' => $tokenData['expires_in'],
                'user' => [
                    'public_id' => $user->public_id,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'full_name' => $user->full_name,
                    'username' => $user->username,
                    'email' => $user->email,
                    'email_verified_at' => $user->email_verified_at,
                ],
            ], 'Connexion sociale réussie.');
        } catch (InvalidStateException $exception) {
            return $this->sendError(
                'La vérification de sécurité auprès du fournisseur a échoué.',
                [],
                401
            );
        } catch (Throwable $exception) {
            report($exception);

            return $this->sendError(
                'Une erreur est survenue pendant la connexion sociale. Veuillez réessayer.',
                [],
                500
            );
        }
    }

    private function isSupportedProvider(string $provider): bool
    {
        return in_array($provider, self::PROVIDERS, true);
    }

    private function stateCacheKey(string $state): string
    {
        return 'auth:social:state:' . hash('sha256', $state);
    }
}
