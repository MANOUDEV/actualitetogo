<?php
namespace App\Services;

use App\Models\User;
use App\Models\UserTrustedDevice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TrustedDeviceService
{
    public function trust(
        User $user,
        Request $request
    ): UserTrustedDevice {
        $plainToken = bin2hex(random_bytes(32));

        $ttlDays = (int) config(
            'authentication.trusted_devices.ttl_days',
            7
        );

        $device = DB::transaction(function () use (
            $user,
            $request,
            $plainToken,
            $ttlDays
        ) {
            return UserTrustedDevice::create([
                'user_id' => $user->getKey(),
                'device_name' => $this->getDeviceName(
                    $request->userAgent()
                ),
                'device_token_hash' => hash('sha256', $plainToken),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'trusted_at' => now(),
                'expires_at' => now()->addDays($ttlDays),
                'last_used_at' => now(),
                'revoked_at' => null,
            ]);
        });

        $this->queueDeviceCookie($plainToken, $ttlDays);

        return $device;
    }

    public function findValidDevice(
        User $user,
        Request $request
    ): ?UserTrustedDevice {
        $plainToken = $request->cookie(
            config(
                'authentication.trusted_devices.cookie_name',
                'login_device'
            )
        );

        if (
            !is_string($plainToken) ||
            strlen($plainToken) !== 64 ||
            !ctype_xdigit($plainToken)
        ) {
            return null;
        }

        $tokenHash = hash('sha256', $plainToken);

        $device = UserTrustedDevice::query()
            ->where('user_id', $user->getKey())
            ->where('device_token_hash', $tokenHash)
            ->whereNull('revoked_at')
            ->where('expires_at', '>', now())
            ->first();

        if (!$device) {
            return null;
        }

        $device->update([
            'last_used_at' => now(),
            'ip_address' => $request->ip(),
        ]);

        return $device;
    }

    public function isTrusted(
        User $user,
        Request $request
    ): bool {
        return $this->findValidDevice($user, $request) !== null;
    }

    public function revokeCurrent(
        User $user,
        Request $request
    ): bool {
        $plainToken = $request->cookie(
            config(
                'authentication.trusted_devices.cookie_name',
                'login_device'
            )
        );

        $revoked = false;

        if (
            is_string($plainToken) &&
            strlen($plainToken) === 64 &&
            ctype_xdigit($plainToken)
        ) {
            $revoked = UserTrustedDevice::query()
                ->where('user_id', $user->getKey())
                ->where('device_token_hash', hash('sha256', $plainToken))
                ->whereNull('revoked_at')
                ->update([
                    'revoked_at' => now(),
                ]) > 0;
        }

        $this->forgetDeviceCookie();

        return $revoked;
    }

    public function revoke(
        User $user,
        int $deviceId
    ): bool {
        return UserTrustedDevice::query()
            ->where('id', $deviceId)
            ->where('user_id', $user->getKey())
            ->whereNull('revoked_at')
            ->update([
                'revoked_at' => now(),
            ]) > 0;
    }

    public function revokeAll(User $user): int
    {
        $count = UserTrustedDevice::query()
            ->where('user_id', $user->getKey())
            ->whereNull('revoked_at')
            ->update([
                'revoked_at' => now(),
            ]);

        $this->forgetDeviceCookie();

        return $count;
    }

    public function getActiveDevices(User $user)
    {
        return UserTrustedDevice::query()
            ->where('user_id', $user->getKey())
            ->whereNull('revoked_at')
            ->where('expires_at', '>', now())
            ->latest('last_used_at')
            ->get([
                'id',
                'device_name',
                'ip_address',
                'trusted_at',
                'expires_at',
                'last_used_at',
            ]);
    }

    public function forgetDeviceCookie(): void
    {
        $name = config(
            'authentication.trusted_devices.cookie_name',
            'login_device'
        );

        Cookie::queue(Cookie::forget($name));
    }

    protected function queueDeviceCookie(
        string $plainToken,
        int $ttlDays
    ): void {
        $name = config(
            'authentication.trusted_devices.cookie_name',
            'login_device'
        );

        $secure = (bool) config(
            'authentication.trusted_devices.cookie_secure',
            app()->isProduction()
        );

        $httpOnly = (bool) config(
            'authentication.trusted_devices.cookie_http_only',
            true
        );

        $sameSite = config(
            'authentication.trusted_devices.cookie_same_site',
            'lax'
        );

        Cookie::queue(cookie(
            $name,
            $plainToken,
            $ttlDays * 24 * 60,
            '/',
            null,
            $secure,
            $httpOnly,
            false,
            $sameSite
        ));
    }

    protected function getDeviceName(?string $userAgent): string
    {
        if (!$userAgent) {
            return 'Appareil inconnu';
        }

        $browser = 'Navigateur inconnu';
        $platform = 'Système inconnu';

        if (Str::contains($userAgent, 'Edg/')) {
            $browser = 'Microsoft Edge';
        } elseif (Str::contains($userAgent, 'Chrome/')) {
            $browser = 'Google Chrome';
        } elseif (Str::contains($userAgent, 'Firefox/')) {
            $browser = 'Mozilla Firefox';
        } elseif (Str::contains($userAgent, 'Safari/')) {
            $browser = 'Safari';
        }

        if (Str::contains($userAgent, 'Windows')) {
            $platform = 'Windows';
        } elseif (Str::contains($userAgent, 'Android')) {
            $platform = 'Android';
        } elseif (Str::contains($userAgent, 'iPhone')) {
            $platform = 'iPhone';
        } elseif (Str::contains($userAgent, 'iPad')) {
            $platform = 'iPad';
        } elseif (Str::contains($userAgent, 'Mac OS')) {
            $platform = 'macOS';
        } elseif (Str::contains($userAgent, 'Linux')) {
            $platform = 'Linux';
        }

        return $browser . ' - ' . $platform;
    }
}
