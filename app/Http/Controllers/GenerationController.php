<?php

namespace App\Http\Controllers;

use App\Models\Generation;
use App\Models\Workflow;
use App\Services\WorkflowExecutor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class GenerationController extends Controller
{
    public function index()
    {
        $generations = Generation::with('workflow')
            ->latest()
            ->get();

        return view('generations.index', compact('generations'));
    }

    public function create()
    {
        $workflows = Workflow::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('generate.index', compact('workflows'));
    }

    public function store(
        Request $request,
        WorkflowExecutor $executor
    ) {
        $validated = $request->validate([
            'workflow_id' => [
                'required',
                'exists:workflows,id',
            ],
            'prompt' => [
                'required',
                'string',
                'max:5000',
            ],
        ]);

        $workflow = Workflow::where('is_active', true)
            ->findOrFail($validated['workflow_id']);

        $generation = Generation::create([
            'user_id' => Auth::id(),
            'workflow_id' => $workflow->id,
            'prompt' => $validated['prompt'],
            'input_data' => [
                'prompt' => $validated['prompt'],
            ],
            'status' => 'running',
            'started_at' => now(),
        ]);

        try {
            $result = $executor->execute(
                $workflow,
                $validated['prompt']
            );

            // Sla een eventuele gegenereerde afbeelding op.
            $outputPath = $this->storeImageOutput(
                $result,
                $generation
            );

            // Verwijder Base64-data voordat het resultaat
            // in de database wordt opgeslagen.
            $safeResult = $this->removeBinaryData($result);

            $generation->update([
                'status' => 'completed',
                'output_path' => $outputPath,
                'input_data' => [
                    'prompt' => $validated['prompt'],
                    'execution_result' => $safeResult,
                ],
                'completed_at' => now(),
            ]);

        } catch (Throwable $exception) {
            report($exception);

            $generation->update([
                'status' => 'failed',
                'error_message' => $exception->getMessage(),
                'completed_at' => now(),
            ]);
        }

        return redirect()->route(
            'generations.show',
            $generation
        );
    }

    public function show(Generation $generation)
    {
        $generation->load('workflow');

        return view('generations.show', compact('generation'));
    }

    /**
     * Slaat een Base64 PNG-afbeelding op via de public disk.
     */
    private function storeImageOutput(
        array $result,
        Generation $generation
    ): ?string {
        $image = $result['output']['image'] ?? null;

        // Geen afbeelding aanwezig? Dan blijft output_path leeg.
        if (!is_array($image) || !isset($image['data'])) {
            return null;
        }

        if (($image['type'] ?? null) !== 'image') {
            throw new RuntimeException(
                'De AI-runtime heeft een onbekend afbeeldingstype teruggestuurd.'
            );
        }

        if (($image['format'] ?? null) !== 'png') {
            throw new RuntimeException(
                'Alleen PNG-afbeeldingen worden momenteel ondersteund.'
            );
        }

        $binary = base64_decode($image['data'], true);

        if ($binary === false || $binary === '') {
            throw new RuntimeException(
                'De ontvangen afbeelding bevat ongeldige Base64-data.'
            );
        }

        $path = 'generations/' . $generation->id . '-' . Str::uuid() . '.png';

        $saved = Storage::disk('public')->put($path, $binary);

        if (!$saved) {
            throw new RuntimeException(
                'De gegenereerde afbeelding kon niet worden opgeslagen.'
            );
        }

        return $path;
    }

    /**
     * Verwijdert binaire data uit resultaten voordat ze
     * in de database worden opgeslagen.
     */
    private function removeBinaryData(array $data): array
    {
        foreach ($data as $key => $value) {
            if ($key === 'data') {
                unset($data[$key]);
                continue;
            }

            if (is_array($value)) {
                $data[$key] = $this->removeBinaryData($value);
            }
        }

        return $data;
    }
}
