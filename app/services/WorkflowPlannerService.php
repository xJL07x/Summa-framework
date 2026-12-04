<?php

namespace App\Services;

use App\Models\AiModel;
use App\Models\Workflow;

class WorkflowPlannerService
{
    public function plan(string $prompt, ?string $selectedModality = null): array
    {
        $modality = $selectedModality ?: $this->detectModality($prompt);

        if (!$modality) {
            return [
                'status' => 'needs_input',
                'message' => 'Ik kan niet bepalen wat je wilt genereren. Selecteer zelf een modality.',
                'modality' => null,
                'workflow' => null,
                'nodes' => [],
                'connections' => [],
                'issues' => [],
            ];
        }

        $workflow = Workflow::with([
            'workflowNodes.node',
            'workflowNodes.outgoingConnections.toNode.node',
        ])
            ->where('modality', $modality)
            ->where('is_active', true)
            ->latest()
            ->first();

        if (!$workflow) {
            return [
                'status' => 'not_found',
                'message' => 'Er is geen actieve workflow gevonden voor deze modality.',
                'modality' => $modality,
                'workflow' => null,
                'nodes' => [],
                'connections' => [],
                'issues' => [],
            ];
        }

        $plannedNodes = [];
        $issues = [];

        foreach ($workflow->workflowNodes as $workflowNode) {
            $node = $workflowNode->node;

            if (!$node || !$node->is_active) {
                $issues[] = 'Een node in de workflow is niet beschikbaar.';
                continue;
            }

            $matchedModel = null;
            $capability = $node->required_capability;

            if ($capability) {
                $matchedModel = AiModel::where('is_active', true)
                    ->whereHas('capabilities', function ($query) use ($capability) {
                        $query->where('capability', $capability);
                    })
                    ->first();

                if (!$matchedModel) {
                    $issues[] = "Geen actief AI-model gevonden voor capability: {$capability}.";
                }
            }

            $plannedNodes[] = [
                'id' => $workflowNode->id,
                'key' => $workflowNode->node_key,
                'name' => $node->name,
                'type' => $node->type,
                'capability' => $capability,
                'model' => $matchedModel?->name,
                'available' => !$capability || $matchedModel !== null,
            ];
        }

        if (count($plannedNodes) === 0) {
            $issues[] = 'Deze workflow bevat geen bruikbare actieve nodes.';
        }

        $connections = [];

        foreach ($workflow->workflowNodes as $workflowNode) {
            foreach ($workflowNode->outgoingConnections as $connection) {
                $connections[] = [
                    'from' => $connection->fromNode->node->name ?? 'Onbekend',
                    'to' => $connection->toNode->node->name ?? 'Onbekend',
                    'output' => $connection->source_output,
                    'input' => $connection->target_input,
                ];
            }
        }

        return [
            'status' => empty($issues) ? 'ready' : 'blocked',
            'message' => empty($issues)
                ? 'Er is een workflowplan samengesteld.'
                : 'Het plan is samengesteld, maar er zijn nog aandachtspunten.',
            'modality' => $modality,
            'workflow' => $workflow,
            'nodes' => $plannedNodes,
            'connections' => $connections,
            'issues' => array_unique($issues),
        ];
    }

    private function detectModality(string $prompt): ?string
    {
        $prompt = mb_strtolower($prompt);

        $keywords = [
            'video' => [
                'video', 'filmpje', 'film', 'clip', 'animatie',
            ],
            'audio' => [
                'audio', 'geluid', 'stem', 'voice', 'muziek',
                'spraak', 'voorlezen', 'sound',
            ],
            'image' => [
                'afbeelding', 'foto', 'plaatje', 'image',
                'illustratie', 'logo', 'tekening',
            ],
            'text' => [
                'tekst', 'verhaal', 'script', 'samenvatting',
                'beschrijving', 'mail',
            ],
        ];

        $matches = [];

        foreach ($keywords as $modality => $words) {
            foreach ($words as $word) {
                if (str_contains($prompt, $word)) {
                    $matches[] = $modality;
                    break;
                }
            }
        }

        return count($matches) === 1 ? $matches[0] : null;
    }
}
