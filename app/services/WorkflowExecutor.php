<?php

namespace App\Services;

use App\Models\Workflow;
use App\Models\WorkflowNode;
use RuntimeException;

class WorkflowExecutor
{
    public function __construct(
        private NodeExecutor $nodeExecutor
    ) {}

    public function execute(
        Workflow $workflow,
        string $prompt
    ): array {
        $workflow->load([
            'workflowNodes.node',
            'workflowNodes.outgoingConnections',
            'workflowNodes.incomingConnections',
        ]);

        if (!$workflow->is_active) {
            throw new RuntimeException(
                'This workflow is inactive.'
            );
        }

        $nodes = $workflow->workflowNodes;

        if ($nodes->isEmpty()) {
            throw new RuntimeException(
                'This workflow has no nodes.'
            );
        }

        $orderedNodes = $this->getExecutionOrder($nodes);

        $results = [];
        $finalOutput = [];

        foreach ($orderedNodes as $workflowNode) {
            $inputs = [];

            foreach ($workflowNode->incomingConnections as $connection) {
                $sourceKey = $connection->from_node_id;
                $sourceOutput = $connection->source_output;
                $targetInput = $connection->target_input;

                if (
                    !isset($results[$sourceKey]) ||
                    !array_key_exists($sourceOutput, $results[$sourceKey])
                ) {
                    throw new RuntimeException(
                        "Missing input from connection to node {$workflowNode->node_key}."
                    );
                }

                $inputs[$targetInput] =
                    $results[$sourceKey][$sourceOutput];
            }

            if ($workflowNode->node->type === 'input') {
                $inputs['prompt'] = $prompt;
            }

            $output = $this->nodeExecutor->execute(
                $workflowNode,
                $inputs
            );

            if (!is_array($output)) {
                throw new RuntimeException(
                    "Node {$workflowNode->node_key} returned invalid output."
                );
            }

            $results[$workflowNode->id] = $output;

            if ($workflowNode->node->type === 'output') {
                $finalOutput = array_merge($finalOutput, $output);
            }
        }

        if (empty($finalOutput)) {
            throw new RuntimeException(
                'Workflow did not produce an output.'
            );
        }

        return [
            'workflow' => $workflow->name,
            'status' => 'completed',
            'nodes_executed' => count($orderedNodes),
            'node_results' => $results,
            'output' => $finalOutput,
        ];
    }

    private function getExecutionOrder($nodes): array
    {
        $nodeIds = $nodes->pluck('id')->all();

        $inDegree = array_fill_keys($nodeIds, 0);
        $adjacency = array_fill_keys($nodeIds, []);

        foreach ($nodes as $node) {
            foreach ($node->outgoingConnections as $connection) {
                $from = $connection->from_node_id;
                $to = $connection->to_node_id;

                if (!isset($inDegree[$from], $inDegree[$to])) {
                    throw new RuntimeException(
                        'Connection references a node outside this workflow.'
                    );
                }

                $adjacency[$from][] = $to;
                $inDegree[$to]++;
            }
        }

        $queue = [];

        foreach ($inDegree as $id => $degree) {
            if ($degree === 0) {
                $queue[] = $id;
            }
        }

        $orderedIds = [];

        while (!empty($queue)) {
            $current = array_shift($queue);
            $orderedIds[] = $current;

            foreach ($adjacency[$current] as $next) {
                $inDegree[$next]--;

                if ($inDegree[$next] === 0) {
                    $queue[] = $next;
                }
            }
        }

        if (count($orderedIds) !== count($nodeIds)) {
            throw new RuntimeException(
                'Workflow contains a cycle. Check your node connections.'
            );
        }

        return array_map(
            fn ($id) => $nodes->firstWhere('id', $id),
            $orderedIds
        );
    }
}
