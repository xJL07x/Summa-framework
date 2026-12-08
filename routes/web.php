<?php

use App\Http\Controllers\WorkflowController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AiModelController;
use App\Http\Controllers\NodeController;
use App\Http\Controllers\WorkflowBuilderController;
use App\Http\Controllers\PlannerController;
use App\Http\Controllers\GenerationController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('ai-models', AiModelController::class);
Route::resource('nodes', NodeController::class);
Route::resource('workflows', WorkflowController::class);

Route::get('/planner', [PlannerController::class, 'index'])
    ->name('planner.index');

Route::post('/planner', [PlannerController::class, 'store'])
    ->name('planner.store');

Route::get('/workflows/{workflow}/builder', [WorkflowBuilderController::class, 'index'])
    ->name('workflows.builder');

Route::post('/workflows/{workflow}/builder/nodes', [WorkflowBuilderController::class, 'addNode'])
    ->name('workflows.builder.nodes.add');

Route::delete('/workflows/{workflow}/builder/nodes/{workflowNode}', [WorkflowBuilderController::class, 'removeNode'])
    ->name('workflows.builder.nodes.remove');

Route::post('/workflows/{workflow}/builder/connections', [WorkflowBuilderController::class, 'connectNodes'])
    ->name('workflows.builder.connections.add');

Route::delete('/workflows/{workflow}/builder/connections/{connection}', [WorkflowBuilderController::class, 'disconnectNodes'])
    ->name('workflows.builder.connections.remove');


Route::get('/generate', [GenerationController::class, 'create'])
    ->name('generate.create');

Route::post('/generate', [GenerationController::class, 'store'])
    ->name('generate.store');

Route::get('/generations', [GenerationController::class, 'index'])
    ->name('generations.index');

Route::get('/generations/{generation}', [GenerationController::class, 'show'])
    ->name('generations.show');
