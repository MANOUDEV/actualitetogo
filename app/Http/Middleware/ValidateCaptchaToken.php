<?php

namespace App\Http\Middleware;

use App\Services\PuzzleCaptchaService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateCaptchaToken
{
    protected array $allowedPurposes = [
        'general',
        'login',
        'registration',
        'password_reset',
        'profile_update',
        'newsletter',
    ];

    public function __construct(
        protected PuzzleCaptchaService $captchaService
    ) {}

    public function handle(
        Request $request,
        Closure $next,
        string $purpose = 'general'
    ): Response {
        if (!in_array($purpose, $this->allowedPurposes, true)) {
            return response()->json([
                'success' => false,
                'message' => 'La finalité de validation CAPTCHA est invalide.',
            ], 500);
        }

        $token = $request->input('captcha_token');

        if (
            !is_string($token) ||
            strlen($token) !== 64 ||
            !ctype_xdigit($token)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'La validation CAPTCHA est obligatoire.',
            ], 422);
        }

        if (!$this->captchaService->consumeToken($token, $purpose)) {
            return response()->json([
                'success' => false,
                'message' => 'Le CAPTCHA est invalide, expiré ou déjà utilisé. Veuillez recommencer.',
            ], 422);
        }

        return $next($request);
    }
}
