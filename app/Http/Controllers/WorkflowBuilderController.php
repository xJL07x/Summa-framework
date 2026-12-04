<?php

namespace App\Http\Controllers;

use App\Models\Workflow;
use App\Models\Node;
use App\Models\WorkflowNode;
use App\Models\WorkflowConnection;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WorkflowBuilderController extends Controller
{
    // Workflow Builder openen
    public function index(Workflow $workflow)
    {
        $workflow->load([
            'workflowNodes.node',
            'workflowNodes.outgoingConnections.toNode.node',
        ]);

        $availableNodes = Node::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('workflows.builder', compact(
            'workflow',
            'availableNodes'
        ));
    }

    // Node toevoegen aan workflow
    public function addNode(Request $request, Workflow $workflow)
    {
        $validated = $request->validate([
            'node_id' => ['required', 'exists:nodes,id'],
            'configuration' => ['nullable', 'json'],
        ]);

        $node = Node::where('is_active', true)
            ->findOrFail($validated['node_id']);

        $workflow->workflowNodes()->create([
            'node_id' => $node->id,
            'node_key' => Str::slug($node->name) . '-' . Str::lower(Str::random(6)),
            'configuration' => $this->decodeJson(
                $validated['configuration'] ?? null
            ),
        ]);

        return back()->with('success', 'Node toegevoegd aan de workflow.');
    }

    // Node verwijderen uit workflow
    public function removeNode(Workflow $workflow, WorkflowNode $workflowNode)
    {
        abort_unless($workflowNode->workflow_id === $workflow->id, 404);

        $workflowNode->delete();

        return back()->with('success', 'Node verwijderd uit de workflow.');
    }

    // Twee nodes verbinden
    public function connectNodes(Request $request, Workflow $workflow)
    {
        $validated = $request->validate([
            'from_node_id' => ['required', 'exists:workflow_nodes,id'],
            'to_node_id' => ['required', 'exists:workflow_nodes,id'],
            'source_output' => ['nullable', 'string', 'max:255'],
            'target_input' => ['nullable', 'string', 'max:255'],
        ]);

        $fromNode = $workflow->workflowNodes()
            ->findOrFail($validated['from_node_id']);

        $toNode = $workflow->workflowNodes()
            ->findOrFail($validated['to_node_id']);

        if ($fromNode->id === $toNode->id) {
            return back()->withErrors([
                'connection' => 'Een node kan niet met zichzelf verbonden worden.'
            ]);
        }

        $alreadyExists = WorkflowConnection::where(
            'from_node_id',
            $fromNode->id
        )->where(
            'to_node_id',
            $toNode->id
        )->exists();

        if ($alreadyExists) {
            return back()->withErrors([
                'connection' => 'Deze verbinding bestaat al.'
            ]);
        }

        WorkflowConnection::create([
            'from_node_id' => $fromNode->id,
            'to_node_id' => $toNode->id,
            'source_output' => $validated['source_output'] ?? null,
            'target_input' => $validated['target_input'] ?? null,
        ]);

        return back()->with('success', 'Nodes succesvol verbonden.');
    }

    // Verbinding verwijderen
    public function disconnectNodes(
        Workflow $workflow,
        WorkflowConnection $connection
    ) {
        $belongsToWorkflow = $workflow->workflowNodes()
                ->where('id', $connection->from_node_id)
                ->exists()
            && $workflow->workflowNodes()
                ->where('id', $connection->to_node_id)
                ->exists();

        abort_unless($belongsToWorkflow, 404);

        $connection->delete();

        return back()->with('success', 'Verbinding verwijderd.');
    }

    private function decodeJson(?string $value): ?array
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        return json_decode($value, true);
    }
}
