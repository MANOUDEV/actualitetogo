<?php
namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class FormSecurityService
{
    public function issue(string $purpose): array
    {
        $token = Str::random(64);
        $key = $this->key($token);
        $ttl = (int) config('authentication.form_security.token_ttl_minutes', 15);

        Cache::put($key, [
            'purpose' => $purpose,
            'issued_at' => now()->timestamp,
            'expires_at' => now()->addMinutes($ttl)->timestamp,
        ], now()->addMinutes($ttl));

        return [
            'form_token' => $token,
            'expires_in' => $ttl * 60,
        ];
    }

    public function validate(
        string $token,
        string $purpose,
        ?string $honeypot = null,
        ?int $minimumSeconds = null
    ): array {
        if ($token === '') {
            return [
                'valid' => false,
                'message' => 'Le jeton de sécurité du formulaire est obligatoire.',
            ];
        }

        if ($honeypot !== null && trim($honeypot) !== '') {
            return [
                'valid' => false,
                'message' => 'La soumission du formulaire a été refusée.',
            ];
        }

        $key = $this->key($token);
        $data = Cache::get($key);

        if (!is_array($data)) {
            return [
                'valid' => false,
                'message' => 'Le formulaire a expiré. Veuillez recommencer.',
            ];
        }

        if (($data['purpose'] ?? null) !== $purpose) {
            Cache::forget($key);

            return [
                'valid' => false,
                'message' => 'Le jeton de sécurité ne correspond pas à cette opération.',
            ];
        }

        if (($data['expires_at'] ?? 0) < now()->timestamp) {
            Cache::forget($key);

            return [
                'valid' => false,
                'message' => 'Le formulaire a expiré. Veuillez recommencer.',
            ];
        }

        $minimumSeconds ??= (int) config(
            'authentication.form_security.minimum_submission_seconds',
            2
        );

        $elapsed = now()->timestamp - (int) ($data['issued_at'] ?? 0);

        if ($elapsed < $minimumSeconds) {
            return [
                'valid' => false,
                'message' => 'Veuillez patienter avant de soumettre le formulaire.',
            ];
        }

        if (!Cache::pull($key)) {
            return [
                'valid' => false,
                'message' => 'Ce formulaire a déjà été soumis.',
            ];
        }

        return [
            'valid' => true,
            'message' => null,
        ];
    }

    protected function key(string $token): string
    {
        return 'form_security_' . hash('sha256', $token);
    }
}
