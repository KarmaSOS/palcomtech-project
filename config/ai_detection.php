<?php

/*
|--------------------------------------------------------------------------
| AI-generated image detection (used when someone publishes a post)
|--------------------------------------------------------------------------
| Every uploaded image is scored from 0 (surely human-made) to 1 (surely AI).
| A score >= "threshold" blocks the post with a warning.
|
| Set these in .env (see README-AI-AND-PASSWORD.md):
|   AI_DETECTION_DRIVER     sightengine | mock | off
|   AI_DETECTION_THRESHOLD  0.85  (0.50 = strict, 0.90 = lenient)
|   AI_DETECTION_FAIL_OPEN  false (true = still allow the post if the detector is unreachable)
|   SIGHTENGINE_API_USER / SIGHTENGINE_API_SECRET
*/

return [
    // sightengine = real detection through the Sightengine API
    // mock        = fake scores from the file name, ONLY for testing the warning flow offline
    // off         = detection disabled
    'driver' => env('AI_DETECTION_DRIVER', 'sightengine'),

    // 0.85 = block when the detector is at least 85% sure the image is AI-generated.
    // High on purpose: wrongly blocking a real artist is worse than letting one AI image slip through.
    'threshold' => (float) env('AI_DETECTION_THRESHOLD', 0.85),

    // false: if the check cannot run (no internet, bad keys, quota used up) the post is NOT published.
    // true : the post is published anyway.
    'fail_open' => (bool) env('AI_DETECTION_FAIL_OPEN', false),

    // Seconds to wait for the detector, per image.
    'timeout' => (int) env('AI_DETECTION_TIMEOUT', 12),

    'sightengine' => [
        'endpoint' => 'https://api.sightengine.com/1.0/check.json',
        'user' => env('SIGHTENGINE_API_USER'),
        'secret' => env('SIGHTENGINE_API_SECRET'),
    ],
];
