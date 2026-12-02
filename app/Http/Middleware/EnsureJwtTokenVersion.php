<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Symfony\Component\HttpFoundation\Response;

class EnsureJwtTokenVersion
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user('api');
        $token = $request->bearerToken();

        if (!$user || !$token || !$user->isActive()) {
            return response()->json([
                'success' => false,
                'message' => 'Session invalide. Veuillez vous reconnecter.',
            ], 401);
        }

        try {
            $payload = JWTAuth::setToken($token)->getPayload();

            $tokenVersion = $payload->get('token_version');

            if (
                !is_numeric($tokenVersion) ||
                (int) $tokenVersion !== (int) $user->auth_token_version
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Votre session a été révoquée. Veuillez vous reconnecter.',
                ], 401);
            }
        } catch (JWTException $exception) {
            return response()->json([
                'success' => false,
                'message' => 'Votre session est invalide ou expirée. Veuillez vous reconnecter.',
            ], 401);
        }

        return $next($request);
    }
}
