<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

/**
 * Asks a detection service how likely it is that an uploaded image is AI-generated.
 *
 * Drivers (config/ai_detection.php):
 *  - sightengine : POST the file to Sightengine's "genai" model, read type.ai_generated (0..1)
 *  - mock        : deterministic fake score from the file name (testing the UI without internet)
 *  - off         : feature disabled
 */
class AiImageDetector
{
    public function driver(): string
    {
        return strtolower(trim((string) config('ai_detection.driver', 'off')));
    }

    public function enabled(): bool
    {
        return !in_array($this->driver(), ['', 'off', 'none', 'false', '0'], true);
    }

    /** Probability (0..1) at or above which an image is blocked. */
    public function threshold(): float
    {
        return max(0.0, min(1.0, (float) config('ai_detection.threshold', 0.85)));
    }

    public function failOpen(): bool
    {
        return (bool) config('ai_detection.fail_open', false);
    }

    public function analyze(UploadedFile $file): AiDetectionResult
    {
        $driver = $this->driver();

        try {
            switch ($driver) {
                case 'sightengine':
                    $score = $this->scoreWithSightengine($file);
                    break;
                case 'mock':
                    $score = $this->scoreWithMock($file);
                    break;
                default:
                    throw new RuntimeException('Unknown AI detection driver "' . $driver . '" (use sightengine, mock or off).');
            }
        } catch (Throwable $e) {
            Log::warning('AI image detection failed (' . $driver . '): ' . $e->getMessage());
            return new AiDetectionResult(null, false, $e->getMessage(), $driver);
        }

        return new AiDetectionResult($score, $score >= $this->threshold(), null, $driver);
    }

    /**
     * Real detection. API reference: https://sightengine.com/docs/ai-generated-image-detection
     * Request : multipart POST  media=<file> models=genai api_user api_secret
     * Response: {"status":"success","type":{"ai_generated":0.001}, ...}
     */
    private function scoreWithSightengine(UploadedFile $file): float
    {
        $user = config('ai_detection.sightengine.user');
        $secret = config('ai_detection.sightengine.secret');
        if (!$user || !$secret) {
            throw new RuntimeException('Sightengine API keys are missing (set SIGHTENGINE_API_USER and SIGHTENGINE_API_SECRET in .env).');
        }

        $contents = @file_get_contents($file->getRealPath());
        if ($contents === false) {
            throw new RuntimeException('Could not read the uploaded image.');
        }

        $response = Http::timeout((int) config('ai_detection.timeout', 12))
            ->connectTimeout(6)
            ->attach('media', $contents, $file->getClientOriginalName() ?: 'image.jpg')
            ->post(config('ai_detection.sightengine.endpoint'), [
                'models' => 'genai',
                'api_user' => $user,
                'api_secret' => $secret,
            ]);

        $json = $response->json() ?? [];

        if (!$response->successful() || ($json['status'] ?? null) !== 'success') {
            $reason = $json['error']['message'] ?? ('HTTP ' . $response->status());
            throw new RuntimeException('Sightengine error: ' . $reason);
        }

        $score = $json['type']['ai_generated'] ?? null;
        if (!is_numeric($score)) {
            throw new RuntimeException('Unexpected response from the detection service.');
        }

        return max(0.0, min(1.0, (float) $score));
    }

    /**
     * TESTING ONLY. A file whose name contains "ai", "midjourney", "dalle" ... gets 97%,
     * everything else gets a low, repeatable score. Lets you see the warning without internet.
     */
    private function scoreWithMock(UploadedFile $file): float
    {
        $name = strtolower((string) $file->getClientOriginalName());

        if (preg_match('/(^|[^a-z])ai([^a-z]|$)|midjourney|dalle|stable[-_ ]?diffusion|generated/', $name)) {
            return 0.97;
        }

        return (crc32($name) % 15 + 3) / 100; // 0.03 - 0.17
    }
}
