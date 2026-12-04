<?php

namespace App\Http\Controllers;

use App\Models\Node;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class NodeController extends Controller
{
    public function index()
    {
        $nodes = Node::latest()->get();

        return view('nodes.index', compact('nodes'));
    }

    public function create()
    {
        return view('nodes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(['input', 'ai_model', 'process', 'output'])],
            'required_capability' => ['nullable', 'string', 'max:255'],
            'input_schema' => ['nullable', 'json'],
            'output_schema' => ['nullable', 'json'],
            'config_schema' => ['nullable', 'json'],
        ]);

        Node::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::lower(Str::random(6)),
            'type' => $validated['type'],
            'required_capability' => $validated['required_capability'] ?? null,
            'input_schema' => $this->decodeJson($validated['input_schema'] ?? null),
            'output_schema' => $this->decodeJson($validated['output_schema'] ?? null),
            'config_schema' => $this->decodeJson($validated['config_schema'] ?? null),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('nodes.index')
            ->with('success', 'Node succesvol toegevoegd.');
    }

    public function show(Node $node)
    {
        return view('nodes.show', compact('node'));
    }

    public function edit(Node $node)
    {
        return view('nodes.edit', compact('node'));
    }

    public function update(Request $request, Node $node)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(['input', 'ai_model', 'process', 'output'])],
            'required_capability' => ['nullable', 'string', 'max:255'],
            'input_schema' => ['nullable', 'json'],
            'output_schema' => ['nullable', 'json'],
            'config_schema' => ['nullable', 'json'],
        ]);

        $node->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::lower(Str::random(6)),
            'type' => $validated['type'],
            'required_capability' => $validated['required_capability'] ?? null,
            'input_schema' => $this->decodeJson($validated['input_schema'] ?? null),
            'output_schema' => $this->decodeJson($validated['output_schema'] ?? null),
            'config_schema' => $this->decodeJson($validated['config_schema'] ?? null),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('nodes.index')
            ->with('success', 'Node succesvol aangepast.');
    }

    public function destroy(Node $node)
    {
        $node->delete();

        return redirect()->route('nodes.index')
            ->with('success', 'Node succesvol verwijderd.');
    }

    private function decodeJson(?string $value): ?array
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        return json_decode($value, true);
    }
}
