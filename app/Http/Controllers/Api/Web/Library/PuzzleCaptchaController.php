<?php
namespace App\Http\Controllers\Api\Web\Library;

use App\Http\Controllers\Api\BaseController;
use App\Services\PuzzleCaptchaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PuzzleCaptchaController extends BaseController
{
    protected array $allowedPurposes = [
        'login',
        'registration',
        'password_reset',
        'profile_update',
        'newsletter',
    ];

    public function __construct(
        protected PuzzleCaptchaService $captchaService
    ) {}

    public function challenge(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'purpose' => [
                'required',
                'string',
                Rule::in($this->allowedPurposes),
            ],
        ]);

        $result = $this->captchaService->createChallenge(
            $validated['purpose']
        );

        return response()->json(
            $result,
            !empty($result['success']) ? 200 : 503
        );
    }

    public function verify(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'challenge_id' => [
                'required',
                'string',
                'uuid',
            ],
            'position_x' => [
                'required',
                'numeric',
                'min:0',
                'max:524',
            ],
        ]);

        $result = $this->captchaService->verifyChallenge(
            $validated['challenge_id'],
            (int) round($validated['position_x'])
        );

        return response()->json(
            $result,
            $result['status'] ?? 422
        );
    }
}
