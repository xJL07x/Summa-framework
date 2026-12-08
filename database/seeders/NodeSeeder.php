<?php

namespace Database\Seeders;

use App\Models\Node;
use Illuminate\Database\Seeder;

class NodeSeeder extends Seeder
{
    public function run(): void
    {
        $nodes = [
            [
                'name' => 'Prompt Input',
                'slug' => 'prompt-input',
                'type' => 'input',
                'required_capability' => null,
                'input_schema' => [],
                'output_schema' => ['prompt' => 'string'],
                'config_schema' => [],
            ],
            [
                'name' => 'Image Generation',
                'slug' => 'image-generation',
                'type' => 'ai_model',
                'required_capability' => 'text-to-image',
                'input_schema' => ['prompt' => 'string'],
                'output_schema' => ['image' => 'file'],
                'config_schema' => [
                    'steps' => 30,
                    'width' => 1024,
                    'height' => 1024,
                ],
            ],
            [
                'name' => 'Image Processing',
                'slug' => 'image-processing',
                'type' => 'process',
                'required_capability' => null,
                'input_schema' => ['image' => 'file'],
                'output_schema' => ['image' => 'file'],
                'config_schema' => [],
            ],
            [
                'name' => 'Image Output',
                'slug' => 'image-output',
                'type' => 'output',
                'required_capability' => null,
                'input_schema' => ['image' => 'file'],
                'output_schema' => [],
                'config_schema' => [],
            ],
            [
                'name' => 'Text Generation',
                'slug' => 'text-generation',
                'type' => 'ai_model',
                'required_capability' => 'text-generation',
                'input_schema' => ['prompt' => 'string'],
                'output_schema' => ['text' => 'string'],
                'config_schema' => [],
            ],
            [
                'name' => 'Text Output',
                'slug' => 'text-output',
                'type' => 'output',
                'required_capability' => null,
                'input_schema' => ['text' => 'string'],
                'output_schema' => [],
                'config_schema' => [],
            ],
            [
                'name' => 'Text-to-Speech',
                'slug' => 'text-to-speech',
                'type' => 'ai_model',
                'required_capability' => 'text-to-speech',
                'input_schema' => ['text' => 'string'],
                'output_schema' => ['audio' => 'file'],
                'config_schema' => [],
            ],
            [
                'name' => 'Audio Output',
                'slug' => 'audio-output',
                'type' => 'output',
                'required_capability' => null,
                'input_schema' => ['audio' => 'file'],
                'output_schema' => [],
                'config_schema' => [],
            ],
            [
                'name' => 'Video Generation',
                'slug' => 'video-generation',
                'type' => 'ai_model',
                'required_capability' => 'text-to-video',
                'input_schema' => ['prompt' => 'string'],
                'output_schema' => ['video' => 'file'],
                'config_schema' => [],
            ],
            [
                'name' => 'Video Output',
                'slug' => 'video-output',
                'type' => 'output',
                'required_capability' => null,
                'input_schema' => ['video' => 'file'],
                'output_schema' => [],
                'config_schema' => [],
            ],
            [
                'name' => 'Translation',
                'slug' => 'translation',
                'type' => 'process',
                'required_capability' => null,
                'input_schema' => ['text' => 'string'],
                'output_schema' => ['text' => 'string'],
                'config_schema' => [],
            ],
            [
                'name' => 'Prompt Enhancement',
                'slug' => 'prompt-enhancement',
                'type' => 'process',
                'required_capability' => null,
                'input_schema' => ['prompt' => 'string'],
                'output_schema' => ['prompt' => 'string'],
                'config_schema' => [],
            ],
        ];

        foreach ($nodes as $data) {
            Node::updateOrCreate(
                ['slug' => $data['slug']],
                array_merge($data, ['is_active' => true])
            );
        }
    }
}
