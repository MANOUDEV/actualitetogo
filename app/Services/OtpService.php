<?php
namespace App\Services;

use App\Models\User;
use App\Models\UserOtpCode;
use App\Notifications\OtpNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Throwable;

class OtpService
{
    protected array $allowedPurposes = [
        'login',
        'registration',
        'password_reset',
        'email_change',
    ];

    public function issue(
        string $email,
        string $purpose,
        ?User $user = null,
        ?string $ipAddress = null
    ): array {
        $email = mb_strtolower(trim($email));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw ValidationException::withMessages([
                'email' => 'Adresse email invalide.',
            ]);
        }

        $this->validatePurpose($purpose);
        $this->checkRateLimits($email, $ipAddress);

        $latest = UserOtpCode::query()
            ->where('email', $email)
            ->where('purpose', $purpose)
            ->latest('id')
            ->first();

        if ($latest && $latest->last_sent_at) {
            $elapsed = now()->timestamp - $latest->last_sent_at->timestamp;
            $delay = (int) config('authentication.otp.resend_delay_seconds', 60);

            if ($elapsed < $delay) {
                throw ValidationException::withMessages([
                    'otp' => [
                        'Veuillez patienter avant de demander un nouveau code.',
                    ],
                ]);
            }
        }

        $maxResends = (int) config('authentication.otp.max_resends', 5);
        $resendCount = $latest ? ((int) $latest->resend_count + 1) : 0;

        if ($resendCount > $maxResends) {
            throw ValidationException::withMessages([
                'otp' => [
                    'Le nombre maximal de renvois du code est atteint.',
                ],
            ]);
        }

        $length = (int) config('authentication.otp.length', 6);
        $ttl = (int) config('authentication.otp.ttl_minutes', 5);
        $maxAttempts = (int) config('authentication.otp.max_attempts', 3);

        $minimum = 10 ** ($length - 1);
        $maximum = (10 ** $length) - 1;
        $code = (string) random_int($minimum, $maximum);

        $otp = DB::transaction(function () use (
            $email,
            $purpose,
            $user,
            $code,
            $ttl,
            $maxAttempts,
            $resendCount
        ) {
            UserOtpCode::query()
                ->where('email', $email)
                ->where('purpose', $purpose)
                ->whereNull('consumed_at')
                ->update([
                    'consumed_at' => now(),
                ]);

            return UserOtpCode::create([
                'user_id' => $user?->getKey(),
                'email' => $email,
                'purpose' => $purpose,
                'code_hash' => Hash::make($code),
                'attempts' => 0,
                'max_attempts' => $maxAttempts,
                'resend_count' => $resendCount,
                'expires_at' => now()->addMinutes($ttl),
                'locked_until' => null,
                'verified_at' => null,
                'consumed_at' => null,
                'last_sent_at' => now(),
            ]);
        });

        try {
            Notification::route('mail', $email)
                ->notify(new OtpNotification($code, $purpose, $ttl));
        } catch (Throwable $exception) {
            $otp->update([
                'consumed_at' => now(),
            ]);

            report($exception);

            throw ValidationException::withMessages([
                'email' => [
                    'Impossible d’envoyer le code de vérification. Veuillez réessayer.',
                ],
            ]);
        }

        $this->recordRateLimits($email, $ipAddress);

        return [
            'success' => true,
            'message' => 'Un code de vérification a été envoyé à votre adresse email.',
            'expires_in' => $ttl * 60,
            'resend_after' => (int) config('authentication.otp.resend_delay_seconds', 60),
        ];
    }

    public function verify(
        string $email,
        string $purpose,
        string $code
    ): array {
        $email = mb_strtolower(trim($email));
        $this->validatePurpose($purpose);

        $length = (int) config('authentication.otp.length', 6);

        if (strlen($code) !== $length || !ctype_digit($code)) {
            throw ValidationException::withMessages([
                'otp' => 'Le code de vérification est invalide.',
            ]);
        }

        $result = DB::transaction(function () use (
            $email,
            $purpose,
            $code
        ) {
            $otp = UserOtpCode::query()
                ->where('email', $email)
                ->where('purpose', $purpose)
                ->whereNull('consumed_at')
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (!$otp) {
                return [
                    'error' => 'Aucun code actif trouvé. Veuillez en demander un nouveau.',
                ];
            }

            if ($otp->expires_at->isPast()) {
                $otp->update([
                    'consumed_at' => now(),
                ]);

                return [
                    'error' => 'Ce code a expiré. Veuillez en demander un nouveau.',
                ];
            }

            if ($otp->verified_at !== null) {
                return [
                    'error' => 'Ce code a déjà été vérifié.',
                ];
            }

            if ($otp->locked_until && $otp->locked_until->isFuture()) {
                return [
                    'error' => 'Ce code est temporairement verrouillé.',
                ];
            }

            if (!Hash::check($code, $otp->code_hash)) {
                $attempts = $otp->attempts + 1;
                $maxAttempts = $otp->max_attempts;

                $updates = [
                    'attempts' => $attempts,
                ];

                if ($attempts >= $maxAttempts) {
                    $updates['locked_until'] = now()->addMinutes(15);
                    $updates['consumed_at'] = now();
                }

                $otp->update($updates);

                return [
                    'error' => $attempts >= $maxAttempts
                        ? 'Nombre maximal de tentatives atteint. Demandez un nouveau code.'
                        : 'Code incorrect. Il vous reste ' .
                        max(0, $maxAttempts - $attempts) .
                        ' tentative(s).',
                ];
            }

            $otp->update([
                'verified_at' => now(),
            ]);

            return [
                'success' => true,
                'message' => 'Code de vérification validé.',
                'verified_at' => now()->toISOString(),
                'purpose' => $purpose,
            ];
        });

        if (isset($result['error'])) {
            throw ValidationException::withMessages([
                'otp' => $result['error'],
            ]);
        }

        return $result;
    }

    public function consumeVerified(
        string $email,
        string $purpose
    ): UserOtpCode {
        $email = mb_strtolower(trim($email));
        $this->validatePurpose($purpose);

        return DB::transaction(function () use ($email, $purpose) {
            $otp = UserOtpCode::query()
                ->where('email', $email)
                ->where('purpose', $purpose)
                ->whereNotNull('verified_at')
                ->whereNull('consumed_at')
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (
                !$otp ||
                $otp->expires_at->isPast() ||
                ($otp->locked_until && $otp->locked_until->isFuture())
            ) {
                throw ValidationException::withMessages([
                    'otp' => 'La vérification email est absente ou expirée. Veuillez recommencer.',
                ]);
            }

            $otp->update([
                'consumed_at' => now(),
            ]);

            return $otp;
        });
    }

    public function invalidate(
        string $email,
        string $purpose
    ): void {
        $email = mb_strtolower(trim($email));
        $this->validatePurpose($purpose);

        UserOtpCode::query()
            ->where('email', $email)
            ->where('purpose', $purpose)
            ->whereNull('consumed_at')
            ->update([
                'consumed_at' => now(),
            ]);
    }

    protected function validatePurpose(string $purpose): void
    {
        if (!in_array($purpose, $this->allowedPurposes, true)) {
            throw ValidationException::withMessages([
                'purpose' => 'Opération OTP non autorisée.',
            ]);
        }
    }

    protected function checkRateLimits(
        string $email,
        ?string $ipAddress
    ): void {
        $emailKey = 'otp_email_' . hash('sha256', $email);
        $emailLimit = (int) config('authentication.otp.user_hourly_limit', 6);

        if (RateLimiter::tooManyAttempts($emailKey, $emailLimit)) {
            throw ValidationException::withMessages([
                'otp' => 'Trop de demandes de codes pour cette adresse email. Réessayez plus tard.',
            ]);
        }

        if ($ipAddress) {
            $ipKey = 'otp_ip_' . hash('sha256', $ipAddress);
            $ipLimit = (int) config('authentication.otp.ip_hourly_limit', 20);

            if (RateLimiter::tooManyAttempts($ipKey, $ipLimit)) {
                throw ValidationException::withMessages([
                    'otp' => 'Trop de demandes depuis votre connexion. Réessayez plus tard.',
                ]);
            }
        }
    }

    protected function recordRateLimits(
        string $email,
        ?string $ipAddress
    ): void {
        $emailKey = 'otp_email_' . hash('sha256', $email);
        RateLimiter::hit($emailKey, 3600);

        if ($ipAddress) {
            $ipKey = 'otp_ip_' . hash('sha256', $ipAddress);
            RateLimiter::hit($ipKey, 3600);
        }
    }
}
