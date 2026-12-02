<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Symfony\Component\HttpFoundation\Response;  

class WebJwtAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $token = $this->getToken($request);
            
            if (!$token) {
                return response()->view('errors.not-authenticated', [
                    'message' => 'Vous devez être connecté pour accéder à cette page.'
                ], 401);
            }

            $user = JWTAuth::setToken($token)->authenticate();

            if (!$user) {
                return response()->view('errors.not-authenticated', [
                    'message' => 'Votre session est invalide. Veuillez vous reconnecter.'
                ], 401);
            }

            auth()->setUser($user);

        } catch (JWTException $e) {
            return response()->view('errors.not-authenticated', [
                'message' => 'Votre session a expiré ou est invalide. Veuillez vous reconnecter.'
            ], 401);
        }

        return $next($request);
    }

    private function getToken(Request $request): ?string
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Token dans Authorization: Bearer TOKEN
        |--------------------------------------------------------------------------
        */
        if ($request->bearerToken()) {
            return $request->bearerToken();
        }

        /*
        |--------------------------------------------------------------------------
        | 2. Token dans un cookie nommé token
        |--------------------------------------------------------------------------
        */
        if ($request->hasCookie('token')) {
            return $request->cookie('token');
        }

        /*
        |--------------------------------------------------------------------------
        | 3. Token dans un cookie nommé jwt_token
        |--------------------------------------------------------------------------
        */
        if ($request->hasCookie('jwt_token')) {
            return $request->cookie('jwt_token');
        }

        /*
        |--------------------------------------------------------------------------
        | 4. Token dans la session
        |--------------------------------------------------------------------------
        */
        if (session()->has('token')) {
            return session('token');
        }

        /*
        |--------------------------------------------------------------------------
        | Aucun token trouvé
        |--------------------------------------------------------------------------
        */
        return null;
    }
}