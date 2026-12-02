<?php
namespace App\Services;

use App\Models\Role;
use App\Models\SocialAccount;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Socialite\Contracts\User as ProviderUser;

class SocialAuthService
{
    private const PROVIDERS = [
        'google',
        'facebook',
    ];

    public function resolveUser(string $provider, ProviderUser $providerUser): User
    {
        if (!in_array($provider, self::PROVIDERS, true)) {
            throw ValidationException::withMessages([
                'provider' => ['Fournisseur de connexion non autorisé.'],
            ]);
        }

        $providerUserId = $providerUser->getId();
        $email = $providerUser->getEmail();

        if (!$providerUserId || !$email) {
            throw ValidationException::withMessages([
                'social' => ['Le fournisseur n’a pas communiqué un identifiant et une adresse e-mail valides.'],
            ]);
        }

        $email = Str::lower(trim($email));
        $emailVerified = $this->isEmailVerified($provider, $providerUser);

        if (!$emailVerified) {
            throw ValidationException::withMessages([
                'email' => ['Votre adresse e-mail doit être vérifiée auprès du fournisseur social.'],
            ]);
        }

        return DB::transaction(function () use (
            $provider,
            $providerUser,
            $providerUserId,
            $email,
            $emailVerified
        ) {
            $socialAccount = SocialAccount::where('provider', $provider)
                ->where('provider_user_id', $providerUserId)
                ->lockForUpdate()
                ->first();

            if ($socialAccount) {
                $user = User::whereKey($socialAccount->user_id)
                    ->lockForUpdate()
                    ->first();

                if (!$user || !$user->isActive()) {
                    throw ValidationException::withMessages([
                        'social' => ['Ce compte utilisateur est indisponible.'],
                    ]);
                }

                $socialAccount->update([
                    'provider_email' => $email,
                    'provider_email_verified' => $emailVerified,
                ]);

                return $user;
            }

            $user = User::where('email', $email)
                ->lockForUpdate()
                ->first();

            if ($user) {
                if (!$user->isActive()) {
                    throw ValidationException::withMessages([
                        'email' => ['Ce compte utilisateur est désactivé.'],
                    ]);
                }

                throw ValidationException::withMessages([
                    'email' => ['Un compte existe déjà avec cette adresse e-mail. Connectez-vous avec votre méthode habituelle avant de lier votre compte social.'],
                ]);
            }

            $role = Role::where('slug', 'visiteur')
                ->where('is_active', true)
                ->first();

            if (!$role) {
                throw ValidationException::withMessages([
                    'role' => ['Le rôle visiteur est introuvable ou inactif.'],
                ]);
            }

            $name = trim($providerUser->getName() ?? '');

            $firstName = $this->extractFirstName($name, $email);
            $lastName = $this->extractLastName($name);

            $user = User::create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'username' => null,
                'email' => $email,
                'password' => Str::random(64),
                'role_id' => $role->id,
                'is_active' => true,
                'email_verified_at' => now(),
                'registered_at' => now(),
            ]);

            $user->socialAccounts()->create([
                'provider' => $provider,
                'provider_user_id' => $providerUserId,
                'provider_email' => $email,
                'provider_email_verified' => $emailVerified,
                'access_token' => null,
                'refresh_token' => null,
                'token_expires_at' => null,
            ]);

            return $user;
        });
    }

    private function isEmailVerified(
        string $provider,
        ProviderUser $providerUser
    ): bool {
        if ($provider === 'google') {
            if (method_exists($providerUser, 'getRaw')) {
                $rawUser = $providerUser->getRaw();

                return filter_var(
                    $rawUser['email_verified'] ?? false,
                    FILTER_VALIDATE_BOOLEAN
                );
            }

            return false;
        }

        return false;
    }

    private function extractFirstName(string $name, string $email): string
    {
        if ($name !== '') {
            return mb_substr(explode(' ', $name)[0], 0, 100);
        }

        return mb_substr(explode('@', $email)[0], 0, 100);
    }

    private function extractLastName(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name));

        if (count($parts) <= 1) {
            return '';
        }

        return mb_substr(
            implode(' ', array_slice($parts, 1)),
            0,
            100
        );
    }
}
