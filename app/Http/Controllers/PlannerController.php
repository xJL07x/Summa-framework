<?php

namespace App\Http\Controllers;

use App\Services\WorkflowPlannerService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PlannerController extends Controller
{
    public function index()
    {
        return view('planner.index');
    }

    public function store(
        Request $request,
        WorkflowPlannerService $planner
    ) {
        $validated = $request->validate([
            'prompt' => ['required', 'string', 'max:5000'],
            'modality' => [
                'nullable',
                Rule::in(['image', 'audio', 'video', 'text']),
            ],
        ]);

        $result = $planner->plan(
            $validated['prompt'],
            $validated['modality'] ?? null
        );

        return view('planner.index', [
            'result' => $result,
            'prompt' => $validated['prompt'],
            'selectedModality' => $validated['modality'] ?? '',
        ]);
    }
}
