<?php
namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Throwable;

class PuzzleCaptchaService
{
    protected int $challengeTtlMinutes = 5;
    protected int $tokenTtlMinutes = 5;
    protected int $maxAttempts = 5;
    protected int $tolerance = 8;
    protected int $imageWidth = 600;
    protected int $imageHeight = 340;
    protected int $pieceSize = 76;
    protected int $piecePadding = 16;
    protected string $challengePrefix = 'captcha_challenge_';
    protected string $tokenPrefix = 'captcha_token_';
    protected string $storageDirectory = 'captcha/puzzles';

    protected array $allowedPurposes = [
        'general',
        'login',
        'registration',
        'password_reset',
        'profile_update',
        'newsletter',
    ];

    public function createChallenge(string $purpose = 'general'): array
    {
        if (!in_array($purpose, $this->allowedPurposes, true)) {
            throw new InvalidArgumentException('Finalité CAPTCHA invalide.');
        }

        if (!function_exists('imagecreatetruecolor')) {
            return [
                'success' => false,
                'status' => 503,
                'message' => 'Le service CAPTCHA nécessite l’extension GD.',
            ];
        }

        $challengeId = (string) Str::uuid();

        try {
            $this->cleanupExpiredFiles();

            $targetX = random_int(
                120,
                $this->imageWidth - $this->pieceSize - 40
            );

            $targetY = random_int(
                50,
                $this->imageHeight - $this->pieceSize - 50
            );

            $files = $this->generatePuzzleImages(
                $challengeId,
                $targetX,
                $targetY
            );

            $expiresAt = now()->addMinutes($this->challengeTtlMinutes);

            $challenge = [
                'challenge_id' => $challengeId,
                'purpose' => $purpose,
                'target_x' => $targetX,
                'attempts' => 0,
                'background_path' => $files['background_path'],
                'piece_path' => $files['piece_path'],
                'created_at' => now()->timestamp,
                'expires_at' => $expiresAt->timestamp,
            ];

            Cache::put(
                $this->challengeKey($challengeId),
                $challenge,
                $expiresAt
            );

            $pieceDimension = $this->pieceSize + ($this->piecePadding * 2);

            return [
                'success' => true,
                'challenge_id' => $challengeId,
                'background_image' => asset(
                    'storage/' . $files['background_path']
                ),
                'piece_image' => asset(
                    'storage/' . $files['piece_path']
                ),
                'image' => [
                    'width' => $this->imageWidth,
                    'height' => $this->imageHeight,
                ],
                'piece' => [
                    'width' => $pieceDimension,
                    'height' => $pieceDimension,
                    'content_width' => $this->pieceSize,
                    'content_height' => $this->pieceSize,
                    'padding' => $this->piecePadding,
                    'start_x' => 0,
                    'x' => $targetX - $this->piecePadding,
                    'y' => $targetY - $this->piecePadding,
                ],
                'slider' => [
                    'min' => 0,
                    'max' => $this->imageWidth - $pieceDimension,
                ],
                'expires_at' => $expiresAt->timestamp,
            ];
        } catch (Throwable $exception) {
            Cache::forget($this->challengeKey($challengeId));

            Storage::disk('public')->delete([
                $this->storageDirectory . '/' . $challengeId . '_background.png',
                $this->storageDirectory . '/' . $challengeId . '_piece.png',
            ]);

            report($exception);

            return [
                'success' => false,
                'status' => 503,
                'message' => 'Impossible de générer le CAPTCHA pour le moment.',
            ];
        }
    }

    protected function generatePuzzleImages(
        string $challengeId,
        int $targetX,
        int $targetY
    ): array {
        $disk = Storage::disk('public');
        $directory = $disk->path($this->storageDirectory);

        File::ensureDirectoryExists($directory);

        $sourceImage = $this->createDynamicImage();

        $background = imagecreatetruecolor(
            $this->imageWidth,
            $this->imageHeight
        );

        if (!$background) {
            imagedestroy($sourceImage);
            throw new \RuntimeException('Impossible de créer le fond du CAPTCHA.');
        }

        imagealphablending($background, true);
        imagesavealpha($background, true);

        imagecopy(
            $background,
            $sourceImage,
            0,
            0,
            0,
            0,
            $this->imageWidth,
            $this->imageHeight
        );

        $this->drawPuzzleHole(
            $background,
            $targetX,
            $targetY,
            $this->pieceSize
        );

        $pieceSizeWithPadding = $this->pieceSize + ($this->piecePadding * 2);

        $piece = imagecreatetruecolor(
            $pieceSizeWithPadding,
            $pieceSizeWithPadding
        );

        if (!$piece) {
            imagedestroy($sourceImage);
            imagedestroy($background);
            throw new \RuntimeException('Impossible de créer la pièce du CAPTCHA.');
        }

        imagealphablending($piece, false);
        imagesavealpha($piece, true);

        $transparent = imagecolorallocatealpha($piece, 0, 0, 0, 127);
        imagefill($piece, 0, 0, $transparent);

        imagealphablending($piece, true);

        $mask = $this->createPuzzleMask($this->pieceSize);

        for ($y = 0; $y < $this->pieceSize; $y++) {
            for ($x = 0; $x < $this->pieceSize; $x++) {
                $maskColor = imagecolorat($mask, $x, $y);
                $alpha = ($maskColor >> 24) & 0x7F;

                if ($alpha < 100) {
                    $sourceColor = imagecolorat(
                        $sourceImage,
                        $targetX + $x,
                        $targetY + $y
                    );

                    $sourceAlpha = ($sourceColor >> 24) & 0x7F;
                    $red = ($sourceColor >> 16) & 0xFF;
                    $green = ($sourceColor >> 8) & 0xFF;
                    $blue = $sourceColor & 0xFF;

                    $color = imagecolorallocatealpha(
                        $piece,
                        $red,
                        $green,
                        $blue,
                        $sourceAlpha
                    );

                    imagesetpixel(
                        $piece,
                        $x + $this->piecePadding,
                        $y + $this->piecePadding,
                        $color
                    );
                }
            }
        }

        $this->drawPuzzleBorder(
            $piece,
            $this->piecePadding,
            $this->piecePadding,
            $this->pieceSize
        );

        $backgroundFile = $challengeId . '_background.png';
        $pieceFile = $challengeId . '_piece.png';

        $backgroundPath = $directory . DIRECTORY_SEPARATOR . $backgroundFile;
        $piecePath = $directory . DIRECTORY_SEPARATOR . $pieceFile;

        $backgroundCreated = imagepng($background, $backgroundPath, 6);
        $pieceCreated = imagepng($piece, $piecePath, 6);

        imagedestroy($sourceImage);
        imagedestroy($background);
        imagedestroy($piece);
        imagedestroy($mask);

        if (!$backgroundCreated || !$pieceCreated) {
            File::delete([$backgroundPath, $piecePath]);

            throw new \RuntimeException('Impossible d’enregistrer les images CAPTCHA.');
        }

        return [
            'background_path' => $this->storageDirectory . '/' . $backgroundFile,
            'piece_path' => $this->storageDirectory . '/' . $pieceFile,
        ];
    }

    protected function createDynamicImage()
    {
        $image = imagecreatetruecolor(
            $this->imageWidth,
            $this->imageHeight
        );

        if (!$image) {
            throw new \RuntimeException('Impossible de créer l’image CAPTCHA.');
        }

        $palettes = [
            [
                [13, 110, 253],
                [111, 66, 193],
            ],
            [
                [13, 202, 240],
                [25, 135, 84],
            ],
            [
                [255, 193, 7],
                [220, 53, 69],
            ],
        ];

        $palette = $palettes[array_rand($palettes)];

        for ($x = 0; $x < $this->imageWidth; $x++) {
            $ratio = $x / max(1, $this->imageWidth - 1);

            $red = (int) (
                $palette[0][0] +
                (($palette[1][0] - $palette[0][0]) * $ratio)
            );

            $green = (int) (
                $palette[0][1] +
                (($palette[1][1] - $palette[0][1]) * $ratio)
            );

            $blue = (int) (
                $palette[0][2] +
                (($palette[1][2] - $palette[0][2]) * $ratio)
            );

            $color = imagecolorallocate($image, $red, $green, $blue);

            imageline(
                $image,
                $x,
                0,
                $x,
                $this->imageHeight,
                $color
            );
        }

        for ($i = 0; $i < 15; $i++) {
            $color = imagecolorallocatealpha(
                $image,
                255,
                255,
                255,
                100
            );

            imagefilledellipse(
                $image,
                random_int(0, $this->imageWidth - 1),
                random_int(0, $this->imageHeight - 1),
                random_int(20, 120),
                random_int(20, 120),
                $color
            );
        }

        return $image;
    }

    protected function drawPuzzleHole(
        $image,
        int $x,
        int $y,
        int $size
    ): void {
        $mask = $this->createPuzzleMask($size);

        $dark = imagecolorallocatealpha(
            $image,
            15,
            23,
            42,
            75
        );

        for ($py = 0; $py < $size; $py++) {
            for ($px = 0; $px < $size; $px++) {
                $maskColor = imagecolorat($mask, $px, $py);
                $alpha = ($maskColor >> 24) & 0x7F;

                if ($alpha < 100) {
                    imagesetpixel(
                        $image,
                        $x + $px,
                        $y + $py,
                        $dark
                    );
                }
            }
        }

        imagedestroy($mask);
    }

    protected function createPuzzleMask(int $size)
    {
        $mask = imagecreatetruecolor($size, $size);

        if (!$mask) {
            throw new \RuntimeException('Impossible de créer le masque CAPTCHA.');
        }

        imagealphablending($mask, false);
        imagesavealpha($mask, true);

        $transparent = imagecolorallocatealpha(
            $mask,
            0,
            0,
            0,
            127
        );

        imagefill($mask, 0, 0, $transparent);

        $solid = imagecolorallocatealpha(
            $mask,
            255,
            255,
            255,
            0
        );

        $radius = (int) ($size * 0.16);

        imagefilledrectangle(
            $mask,
            0,
            0,
            $size - 1,
            $size - 1,
            $solid
        );

        imagefilledellipse(
            $mask,
            (int) ($size / 2),
            0,
            $radius * 2,
            $radius * 2,
            $solid
        );

        imagefilledellipse(
            $mask,
            $size - 1,
            (int) ($size / 2),
            $radius * 2,
            $radius * 2,
            $solid
        );

        imagefilledellipse(
            $mask,
            (int) ($size / 2),
            $size - 1,
            $radius * 2,
            $radius * 2,
            $solid
        );

        imagefilledellipse(
            $mask,
            0,
            (int) ($size / 2),
            $radius * 2,
            $radius * 2,
            $solid
        );

        return $mask;
    }

    protected function drawPuzzleBorder(
        $image,
        int $offsetX,
        int $offsetY,
        int $size
    ): void {
        $white = imagecolorallocatealpha(
            $image,
            255,
            255,
            255,
            40
        );

        imagesetthickness($image, 2);

        imagerectangle(
            $image,
            $offsetX,
            $offsetY,
            $offsetX + $size - 1,
            $offsetY + $size - 1,
            $white
        );
    }

    public function verifyChallenge(
        string $challengeId,
        int $positionX
    ): array {
        $pieceDimension = $this->pieceSize + ($this->piecePadding * 2);

        if (
            !Str::isUuid($challengeId) ||
            $positionX < 0 ||
            $positionX > $this->imageWidth - $pieceDimension
        ) {
            return [
                'success' => false,
                'status' => 422,
                'message' => 'Les données du CAPTCHA sont invalides.',
            ];
        }

        $key = $this->challengeKey($challengeId);

        try {
            return Cache::lock($key . '_lock', 10)->block(3, function () use (
                $key,
                $positionX
            ) {
                $challenge = Cache::get($key);

                if (!is_array($challenge)) {
                    return [
                        'success' => false,
                        'status' => 422,
                        'message' => 'Le CAPTCHA est invalide ou expiré.',
                    ];
                }

                if (($challenge['expires_at'] ?? 0) <= now()->timestamp) {
                    $this->deleteChallengeFiles($challenge);
                    Cache::forget($key);

                    return [
                        'success' => false,
                        'status' => 422,
                        'message' => 'Le CAPTCHA est expiré.',
                    ];
                }

                if (($challenge['attempts'] ?? 0) >= $this->maxAttempts) {
                    $this->deleteChallengeFiles($challenge);
                    Cache::forget($key);

                    return [
                        'success' => false,
                        'status' => 429,
                        'message' => 'Nombre maximal de tentatives atteint.',
                    ];
                }

                if (!isset($challenge['target_x'], $challenge['purpose'])) {
                    $this->deleteChallengeFiles($challenge);
                    Cache::forget($key);

                    return [
                        'success' => false,
                        'status' => 422,
                        'message' => 'Le CAPTCHA est invalide.',
                    ];
                }

                $actualPosition = $positionX + $this->piecePadding;

                $difference = abs(
                    (int) $challenge['target_x'] - $actualPosition
                );

                if ($difference > $this->tolerance) {
                    $challenge['attempts']++;

                    if ($challenge['attempts'] >= $this->maxAttempts) {
                        $this->deleteChallengeFiles($challenge);
                        Cache::forget($key);

                        return [
                            'success' => false,
                            'status' => 429,
                            'message' => 'Nombre maximal de tentatives atteint. Veuillez recommencer.',
                            'attempts_remaining' => 0,
                        ];
                    }

                    $remainingSeconds = max(
                        1,
                        $challenge['expires_at'] - now()->timestamp
                    );

                    Cache::put(
                        $key,
                        $challenge,
                        now()->addSeconds($remainingSeconds)
                    );

                    return [
                        'success' => false,
                        'status' => 422,
                        'message' => 'La pièce n’est pas correctement positionnée.',
                        'attempts_remaining' => max(
                            0,
                            $this->maxAttempts - $challenge['attempts']
                        ),
                    ];
                }

                $captchaToken = bin2hex(random_bytes(32));

                $tokenExpiresAt = now()->addMinutes(
                    $this->tokenTtlMinutes
                );

                Cache::put(
                    $this->tokenKey($captchaToken),
                    [
                        'purpose' => $challenge['purpose'],
                        'created_at' => now()->timestamp,
                        'expires_at' => $tokenExpiresAt->timestamp,
                    ],
                    $tokenExpiresAt
                );

                $this->deleteChallengeFiles($challenge);
                Cache::forget($key);

                return [
                    'success' => true,
                    'status' => 200,
                    'message' => 'CAPTCHA validé.',
                    'captcha_token' => $captchaToken,
                ];
            });
        } catch (Throwable $exception) {
            report($exception);

            return [
                'success' => false,
                'status' => 503,
                'message' => 'Le service CAPTCHA est temporairement indisponible.',
            ];
        }
    }

    public function consumeToken(
        string $token,
        string $purpose = 'general'
    ): bool {
        if (
            $token === '' ||
            strlen($token) !== 64 ||
            !ctype_xdigit($token) ||
            !in_array($purpose, $this->allowedPurposes, true)
        ) {
            return false;
        }

        $key = $this->tokenKey($token);

        try {
            return Cache::lock($key . '_lock', 10)->block(3, function () use (
                $key,
                $purpose
            ) {
                $captcha = Cache::get($key);

                if (!is_array($captcha)) {
                    return false;
                }

                if (($captcha['purpose'] ?? null) !== $purpose) {
                    return false;
                }

                if (($captcha['expires_at'] ?? 0) <= now()->timestamp) {
                    Cache::forget($key);
                    return false;
                }

                Cache::forget($key);

                return true;
            });
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }
    }

    protected function deleteChallengeFiles(array $challenge): void
    {
        $paths = [];

        foreach (
            [
                $challenge['background_path'] ?? null,
                $challenge['piece_path'] ?? null,
            ] as $path
        ) {
            if (
                is_string($path) &&
                str_starts_with($path, $this->storageDirectory . '/')
            ) {
                $paths[] = $path;
            }
        }

        if ($paths !== []) {
            Storage::disk('public')->delete($paths);
        }
    }

    protected function cleanupExpiredFiles(): void
    {
        $directory = Storage::disk('public')->path(
            $this->storageDirectory
        );

        if (!File::exists($directory)) {
            return;
        }

        $expirationTimestamp = now()
            ->subMinutes($this->challengeTtlMinutes + 5)
            ->timestamp;

        foreach (File::files($directory) as $file) {
            if ($file->getMTime() < $expirationTimestamp) {
                File::delete($file->getPathname());
            }
        }
    }

    protected function challengeKey(string $challengeId): string
    {
        return $this->challengePrefix . $challengeId;
    }

    protected function tokenKey(string $token): string
    {
        return $this->tokenPrefix . hash('sha256', $token);
    }
}
