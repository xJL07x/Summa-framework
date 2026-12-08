<?php

namespace App\Services;

use App\Adapters\AdapterManager;
use App\Models\AiModel;
use App\Models\WorkflowNode;
use RuntimeException;

class NodeExecutor
{
    public function __construct(
        private AdapterManager $adapterManager
    ) {}

    public function execute(
        WorkflowNode $workflowNode,
        array $inputs
    ): array {
        $node = $workflowNode->node;

        if (!$node || !$node->is_active) {
            throw new RuntimeException(
                'Node is missing or inactive.'
            );
        }

        $configuration = $workflowNode->configuration ?? [];

        return match ($node->type) {
            'input' => $this->executeInput($inputs),
            'ai_model' => $this->executeAIModel(
                $node->required_capability,
                $inputs,
                $configuration
            ),
            'process' => $this->executeProcess($node->slug, $inputs),
            'output' => $inputs,
            default => throw new RuntimeException(
                "Unknown node type: {$node->type}"
            ),
        };
    }

    private function executeInput(array $inputs): array
    {
        return [
            'prompt' => $inputs['prompt'] ?? '',
        ];
    }

    private function executeAIModel(
        ?string $capability,
        array $inputs,
        array $configuration
    ): array {
        if (!$capability) {
            throw new RuntimeException(
                'AI node has no required capability.'
            );
        }

        $model = AiModel::where('is_active', true)
            ->whereHas('capabilities', function ($query) use ($capability) {
                $query->where('capability', $capability);
            })
            ->first();

        if (!$model) {
            throw new RuntimeException(
                "No active AI model found for capability: {$capability}"
            );
        }

        $adapter = $this->adapterManager->resolve(
            $model->adapter_key ?? ''
        );

        return $adapter->generate(
            $model,
            $capability,
            $inputs,
            $configuration
        );
    }

    private function executeProcess(
        string $slug,
        array $inputs
    ): array {
        return match ($slug) {
            'prompt-enhancement' => [
                'prompt' => trim($inputs['prompt'] ?? ''),
            ],

            'translation' => [
                'text' => $inputs['text'] ?? '',
            ],

            default => $inputs,
        };
    }
}
