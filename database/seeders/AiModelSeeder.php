<?php

namespace Database\Seeders;

use App\Models\AiModel;
use App\Models\ModelCapability;
use Illuminate\Database\Seeder;

class AiModelSeeder extends Seeder
{
    public function run(): void
    {
        $models = [
            [
                'name' => 'Stable Diffusion XL',
                'slug' => 'stable-diffusion-xl',
                'provider' => 'Stability AI',
                'model_identifier' => 'stabilityai/stable-diffusion-xl-base-1.0',
                'modality' => 'image',
                'adapter_key' => 'stable_diffusion',
                'capabilities' => ['text-to-image', 'image-to-image'],
            ],
            [
                'name' => 'Whisper',
                'slug' => 'whisper',
                'provider' => 'OpenAI',
                'model_identifier' => 'openai/whisper',
                'modality' => 'audio',
                'adapter_key' => 'whisper',
                'capabilities' => ['speech-to-text'],
            ],
            [
                'name' => 'Text Generator',
                'slug' => 'text-generator',
                'provider' => 'Local AI',
                'model_identifier' => 'local/text-model',
                'modality' => 'text',
                'adapter_key' => 'text_generator',
                'capabilities' => ['text-generation'],
            ],
            [
                'name' => 'Text to Speech',
                'slug' => 'text-to-speech',
                'provider' => 'Local AI',
                'model_identifier' => 'local/tts-model',
                'modality' => 'audio',
                'adapter_key' => 'tts',
                'capabilities' => ['text-to-speech'],
            ],
            [
                'name' => 'Video Generator',
                'slug' => 'video-generator',
                'provider' => 'Local AI',
                'model_identifier' => 'local/video-model',
                'modality' => 'video',
                'adapter_key' => 'video_generator',
                'capabilities' => ['text-to-video'],
            ],
        ];

        foreach ($models as $data) {
            $capabilities = $data['capabilities'];
            unset($data['capabilities']);

            $model = AiModel::updateOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, ['is_active' => true])
            );

            foreach ($capabilities as $capability) {
                ModelCapability::updateOrCreate(
                    [
                        'ai_model_id' => $model->id,
                        'capability' => $capability,
                    ],
                    []
                );
            }
        }
    }
}
