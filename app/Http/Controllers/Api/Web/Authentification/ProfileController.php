<?php
namespace App\Http\Controllers\Api\Web\Authentification;

use App\Http\Controllers\Api\BaseController;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends BaseController
{
    private const EMAIL_CHANGE_PURPOSE = 'email_change';
    private const EMAIL_CHANGE_TTL = 600;

    public function __construct(
        protected OtpService $otpService
    ) {}

    public function show(Request $request): JsonResponse
    {
        $user = $request->user();

        return $this->sendResponse([
            'user' => $this->formatUser($user),
        ], 'Profil récupéré avec succès.');
    }

    public function update(Request $request): JsonResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'first_name' => ['sometimes', 'required', 'string', 'max:100'],
            'last_name' => ['sometimes', 'required', 'string', 'max:100'],
            'username' => [
                'sometimes',
                'nullable',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
        ]);

        if (empty($data)) {
            return $this->sendError(
                'Aucune information à modifier.',
                [],
                422
            );
        }

        DB::transaction(function () use ($user, $data) {
            $user->fill($data);

            $user->full_name = trim(
                $user->first_name . ' ' . $user->last_name
            );

            $user->save();
        });

        return $this->sendResponse([
            'user' => $this->formatUser($user->fresh()),
        ], 'Profil modifié avec succès.');
    }

    public function requestEmailChange(Request $request): JsonResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
        ]);

        $newEmail = strtolower(trim($data['email']));

        if ($newEmail === strtolower($user->email)) {
            return $this->sendError(
                'Cette adresse e-mail est déjà associée à votre compte.',
                [],
                422
            );
        }

        $otpData = $this->otpService->issue(
            $newEmail,
            self::EMAIL_CHANGE_PURPOSE,
            $user,
            $request->ip()
        );

        Cache::put(
            $this->emailChangeCacheKey($user->id),
            [
                'email' => $newEmail,
                'requested_at' => now()->timestamp,
            ],
            now()->addSeconds(self::EMAIL_CHANGE_TTL)
        );

        return $this->sendResponse([
            'email' => $newEmail,
            'expires_in' => $otpData['expires_in'] ?? null,
            'resend_after' => $otpData['resend_after'] ?? null,
        ], 'Un code de vérification a été envoyé à votre nouvelle adresse e-mail.');
    }

    public function verifyEmailChange(Request $request): JsonResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'code' => ['required', 'digits:6'],
        ]);

        $newEmail = strtolower(trim($data['email']));

        $pendingChange = Cache::get(
            $this->emailChangeCacheKey($user->id)
        );

        if (
            !is_array($pendingChange) ||
            ($pendingChange['email'] ?? null) !== $newEmail
        ) {
            return $this->sendError(
                'Aucune demande de changement d’adresse e-mail valide ne correspond à cette adresse.',
                [],
                422
            );
        }

        if (
            DB::table('users')
            ->where('email', $newEmail)
            ->where('id', '!=', $user->id)
            ->exists()
        ) {
            return $this->sendError(
                'Cette adresse e-mail est déjà utilisée par un autre compte.',
                [],
                422
            );
        }

        $this->otpService->verify(
            $newEmail,
            self::EMAIL_CHANGE_PURPOSE,
            $data['code']
        );

        $this->otpService->consumeVerified(
            $newEmail,
            self::EMAIL_CHANGE_PURPOSE
        );

        DB::transaction(function () use ($user, $newEmail) {
            $user->email = $newEmail;
            $user->email_verified_at = now();
            $user->save();
        });

        Cache::forget($this->emailChangeCacheKey($user->id));

        return $this->sendResponse([
            'user' => $this->formatUser($user->fresh()),
        ], 'Votre adresse e-mail a été modifiée et vérifiée avec succès.');
    }

    public function changePassword(Request $request): JsonResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        if (!Hash::check($data['current_password'], $user->password)) {
            return $this->sendError(
                'Votre ancien mot de passe est incorrect.',
                [],
                422
            );
        }

        if (Hash::check($data['new_password'], $user->password)) {
            return $this->sendError(
                'Le nouveau mot de passe doit être différent de votre ancien mot de passe.',
                [],
                422
            );
        }

        $user->password = $data['new_password'];
        $user->save();

        return $this->sendResponse(
            [],
            'Votre mot de passe a été modifié avec succès.'
        );
    }

    private function formatUser(User $user): array
    {
        return [
            'public_id' => $user->public_id,
            'first_name' => $user->first_name,
            'last_name' => $user->last_name,
            'full_name' => $user->full_name,
            'username' => $user->username,
            'email' => $user->email,
            'email_verified_at' => $user->email_verified_at,
        ];
    }

    private function emailChangeCacheKey(int $userId): string
    {
        return 'auth:profile:email-change:' . $userId;
    }
}
