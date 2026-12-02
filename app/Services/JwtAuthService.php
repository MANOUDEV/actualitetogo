<?php
namespace App\Services;

use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class JwtAuthService
{
    public function issue(User $user): array
    {
        $user->refresh();

        if (!$user->isActive()) {
            throw new AuthenticationException('Ce compte est désactivé.');
        }

        return $this->formatTokenResponse(
            JWTAuth::fromUser($user)
        );
    }

    public function authenticate(string $token): ?User
    {
        try {
            $user = JWTAuth::setToken($token)->authenticate();

            if (!$user instanceof User || !$user->isActive()) {
                return null;
            }

            $tokenVersion = JWTAuth::getPayload()->get('token_version');

            if (
                $tokenVersion === null ||
                (int) $tokenVersion !== (int) $user->auth_token_version
            ) {
                return null;
            }

            return $user;
        } catch (JWTException $exception) {
            return null;
        }
    }

    public function refresh(string $token): array
    {
        try {
            $newToken = JWTAuth::setToken($token)->refresh();

            $user = JWTAuth::setToken($newToken)->authenticate();

            if (!$user instanceof User || !$user->isActive()) {
                JWTAuth::setToken($newToken)->invalidate();

                throw new AuthenticationException(
                    'Votre session n’est plus valide. Veuillez vous reconnecter.'
                );
            }

            $tokenVersion = JWTAuth::getPayload()->get('token_version');

            if (
                $tokenVersion === null ||
                (int) $tokenVersion !== (int) $user->auth_token_version
            ) {
                JWTAuth::setToken($newToken)->invalidate();

                throw new AuthenticationException(
                    'Votre session a été révoquée. Veuillez vous reconnecter.'
                );
            }

            return $this->formatTokenResponse($newToken);
        } catch (AuthenticationException $exception) {
            throw $exception;
        } catch (JWTException $exception) {
            throw new AuthenticationException(
                'Votre session a expiré. Veuillez vous reconnecter.'
            );
        }
    }

    public function invalidate(string $token): bool
    {
        try {
            JWTAuth::setToken($token)->invalidate();

            return true;
        } catch (JWTException $exception) {
            return false;
        }
    }

    public function getTokenFromRequest(Request $request): ?string
    {
        $token = $request->bearerToken();

        return is_string($token) && $token !== ''
            ? $token
            : null;
    }

    public function formatTokenResponse(string $token): array
    {
        return [
            'access_token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => (int) config('jwt.ttl', 60) * 60,
        ];
    }
}
