<?php

namespace App\Services;

/**
 * Outcome of checking ONE image.
 *  - score   : 0.0 - 1.0 probability that the image is AI-generated (null when the check failed)
 *  - flagged : true when score >= threshold
 *  - error   : technical reason when the check could not be completed
 */
class AiDetectionResult
{
    public function __construct(
        public readonly ?float $score,
        public readonly bool $flagged,
        public readonly ?string $error = null,
        public readonly string $driver = ''
    ) {
    }

    public function failed(): bool
    {
        return $this->error !== null;
    }

    /** Score as a whole percentage (0-100), or null when unknown. */
    public function percent(): ?int
    {
        return $this->score === null ? null : (int) round($this->score * 100);
    }
}
