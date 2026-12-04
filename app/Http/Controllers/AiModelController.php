<?php

namespace App\Http\Controllers;

use App\Models\AiModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AiModelController extends Controller
{
    // Alle AI-modellen bekijken
    public function index()
    {
        $aiModels = AiModel::with('capabilities')
            ->latest()
            ->get();

        return view('ai-models.index', compact('aiModels'));
    }

    // Formulier voor nieuw AI-model
    public function create()
    {
        return view('ai-models.create');
    }

    // Nieuw AI-model opslaan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'provider' => ['nullable', 'string', 'max:255'],
            'model_identifier' => ['required', 'string', 'max:255'],
            'modality' => [
                'required',
                Rule::in(['image', 'audio', 'video', 'text']),
            ],
            'adapter_key' => ['nullable', 'string', 'max:255'],
            'capabilities' => ['required', 'array', 'min:1'],
            'capabilities.*' => ['required', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated) {
            $aiModel = AiModel::create([
                'name' => $validated['name'],
                'slug' => Str::slug($validated['name']),
                'provider' => $validated['provider'] ?? null,
                'model_identifier' => $validated['model_identifier'],
                'modality' => $validated['modality'],
                'adapter_key' => $validated['adapter_key'] ?? null,
                'is_active' => true,
            ]);

            foreach (array_unique($validated['capabilities']) as $capability) {
                $aiModel->capabilities()->create([
                    'capability' => $capability,
                ]);
            }
        });

        return redirect()
            ->route('ai-models.index')
            ->with('success', 'AI-model succesvol toegevoegd.');
    }

    // Eén AI-model bekijken
    public function show(AiModel $aiModel)
    {
        $aiModel->load('capabilities');

        return view('ai-models.show', compact('aiModel'));
    }

    // Formulier voor aanpassen
    public function edit(AiModel $aiModel)
    {
        $aiModel->load('capabilities');

        return view('ai-models.edit', compact('aiModel'));
    }

    // AI-model aanpassen
    public function update(Request $request, AiModel $aiModel)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'provider' => ['nullable', 'string', 'max:255'],
            'model_identifier' => ['required', 'string', 'max:255'],
            'modality' => [
                'required',
                Rule::in(['image', 'audio', 'video', 'text']),
            ],
            'adapter_key' => ['nullable', 'string', 'max:255'],
            'capabilities' => ['required', 'array', 'min:1'],
            'capabilities.*' => ['required', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated, $aiModel) {
            $aiModel->update([
                'name' => $validated['name'],
                'slug' => Str::slug($validated['name']),
                'provider' => $validated['provider'] ?? null,
                'model_identifier' => $validated['model_identifier'],
                'modality' => $validated['modality'],
                'adapter_key' => $validated['adapter_key'] ?? null,
            ]);

            $aiModel->capabilities()->delete();

            foreach (array_unique($validated['capabilities']) as $capability) {
                $aiModel->capabilities()->create([
                    'capability' => $capability,
                ]);
            }
        });

        return redirect()
            ->route('ai-models.index')
            ->with('success', 'AI-model succesvol aangepast.');
    }

    // AI-model verwijderen
    public function destroy(AiModel $aiModel)
    {
        $aiModel->delete();

        return redirect()
            ->route('ai-models.index')
            ->with('success', 'AI-model succesvol verwijderd.');
    }
}
