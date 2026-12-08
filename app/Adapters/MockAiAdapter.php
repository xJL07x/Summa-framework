<?php

namespace App\Adapters;

use App\Contracts\AIModelAdapter;
use App\Models\AiModel;
use RuntimeException;

class MockAIAdapter implements AIModelAdapter
{
    public function generate(
        AiModel $model,
        string $capability,
        array $inputs,
        array $configuration
    ): array {
        $prompt = $inputs['prompt'] ?? $inputs['text'] ?? '';

        return match ($capability) {
            'text-to-image', 'image-to-image' => [
                'image' => [
                    'type' => 'mock',
                    'message' => 'Test image generated successfully.',
                    'prompt' => $prompt,
                ],
            ],

            'text-generation' => [
                'text' => "This is a test response for: {$prompt}",
            ],

            'text-to-speech' => [
                'audio' => [
                    'type' => 'mock',
                    'message' => 'Test audio generated successfully.',
                    'text' => $prompt,
                ],
            ],

            'speech-to-text' => [
                'text' => 'This is a mock transcription.',
            ],

            'text-to-video', 'image-to-video' => [
                'video' => [
                    'type' => 'mock',
                    'message' => 'Test video generated successfully.',
                    'prompt' => $prompt,
                ],
            ],

            default => throw new RuntimeException(
                "Unsupported mock capability: {$capability}"
            ),
        };
    }
}
