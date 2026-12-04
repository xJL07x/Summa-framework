<?php

namespace App\Http\Controllers;

use App\Models\Workflow;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class WorkflowController extends Controller
{
    public function index()
    {
        $workflows = Workflow::withCount('workflowNodes')
            ->latest()
            ->get();

        return view('workflows.index', compact('workflows'));
    }

    public function create()
    {
        return view('workflows.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'modality' => [
                'required',
                Rule::in(['image', 'audio', 'video', 'text'])
            ],
        ]);

        Workflow::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::lower(Str::random(6)),
            'description' => $validated['description'] ?? null,
            'modality' => $validated['modality'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('workflows.index')
            ->with('success', 'Workflow succesvol aangemaakt.');
    }

    public function show(Workflow $workflow)
    {
        $workflow->load('workflowNodes.node');

        return view('workflows.show', compact('workflow'));
    }

    public function edit(Workflow $workflow)
    {
        return view('workflows.edit', compact('workflow'));
    }

    public function update(Request $request, Workflow $workflow)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'modality' => [
                'required',
                Rule::in(['image', 'audio', 'video', 'text'])
            ],
        ]);

        $workflow->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::lower(Str::random(6)),
            'description' => $validated['description'] ?? null,
            'modality' => $validated['modality'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('workflows.index')
            ->with('success', 'Workflow succesvol aangepast.');
    }

    public function destroy(Workflow $workflow)
    {
        $workflow->delete();

        return redirect()
            ->route('workflows.index')
            ->with('success', 'Workflow succesvol verwijderd.');
    }
}
