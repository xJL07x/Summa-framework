<?php

namespace Database\Seeders;

use App\Models\Node;
use App\Models\Workflow;
use App\Models\WorkflowConnection;
use Illuminate\Database\Seeder;

class WorkflowSeeder extends Seeder
{
    public function run(): void
    {
        $definitions = [
            'image-generation' => [
                'name' => 'Image Generation',
                'description' => 'Generate and process images using AI.',
                'modality' => 'image',
                'nodes' => [
                    'prompt-input',
                    'image-generation',
                    'image-processing',
                    'image-output',
                ],
                'connections' => [
                    ['prompt-input', 'image-generation', 'prompt', 'prompt'],
                    ['image-generation', 'image-processing', 'image', 'image'],
                    ['image-processing', 'image-output', 'image', 'image'],
                ],
            ],
            'text-generation' => [
                'name' => 'Text Generation',
                'description' => 'Generate text using an AI model.',
                'modality' => 'text',
                'nodes' => [
                    'prompt-input',
                    'text-generation',
                    'text-output',
                ],
                'connections' => [
                    ['prompt-input', 'text-generation', 'prompt', 'prompt'],
                    ['text-generation', 'text-output', 'text', 'text'],
                ],
            ],
            'audio-generation' => [
                'name' => 'Audio Generation',
                'description' => 'Convert text into spoken audio.',
                'modality' => 'audio',
                'nodes' => [
                    'prompt-input',
                    'text-to-speech',
                    'audio-output',
                ],
                'connections' => [
                    ['prompt-input', 'text-to-speech', 'prompt', 'text'],
                    ['text-to-speech', 'audio-output', 'audio', 'audio'],
                ],
            ],
            'video-generation' => [
                'name' => 'Video Generation',
                'description' => 'Generate videos using an AI model.',
                'modality' => 'video',
                'nodes' => [
                    'prompt-input',
                    'video-generation',
                    'video-output',
                ],
                'connections' => [
                    ['prompt-input', 'video-generation', 'prompt', 'prompt'],
                    ['video-generation', 'video-output', 'video', 'video'],
                ],
            ],
        ];

        foreach ($definitions as $slug => $definition) {
            $workflow = Workflow::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $definition['name'],
                    'description' => $definition['description'],
                    'modality' => $definition['modality'],
                    'is_active' => true,
                ]
            );

            $workflowNodes = [];

            foreach ($definition['nodes'] as $nodeSlug) {
                $node = Node::where('slug', $nodeSlug)->firstOrFail();

                $workflowNode = $workflow->workflowNodes()->updateOrCreate(
                    ['node_key' => $nodeSlug],
                    [
                        'node_id' => $node->id,
                        'configuration' => $node->config_schema,
                    ]
                );

                $workflowNodes[$nodeSlug] = $workflowNode;
            }

            foreach ($definition['connections'] as [$from, $to, $output, $input]) {
                WorkflowConnection::firstOrCreate(
                    [
                        'from_node_id' => $workflowNodes[$from]->id,
                        'to_node_id' => $workflowNodes[$to]->id,
                        'source_output' => $output,
                        'target_input' => $input,
                    ]
                );
            }
        }
    }
}
