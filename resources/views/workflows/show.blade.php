
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $workflow->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

<div class="max-w-4xl mx-auto p-8">

    <a href="{{ route('workflows.index') }}" class="text-indigo-600 hover:underline">
        ← Terug naar workflows
    </a>

    <div class="bg-white rounded-xl shadow p-8 mt-5">

        <div class="flex justify-between items-start mb-6">
            <div>
                <h1 class="text-3xl font-bold">{{ $workflow->name }}</h1>
                <p class="text-gray-500 mt-1">{{ $workflow->slug }}</p>
            </div>

            <a href="{{ route('workflows.edit', $workflow) }}"
               class="bg-indigo-600 text-white px-4 py-2 rounded-lg">
                Bewerken
            </a>
        </div>

        <div class="grid grid-cols-2 gap-6 mb-8">
            <div>
                <p class="text-gray-500 text-sm">Modality</p>
                <p class="font-semibold capitalize">{{ $workflow->modality }}</p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Status</p>
                <p class="font-semibold">
                    {{ $workflow->is_active ? 'Actief' : 'Inactief' }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Aangemaakt op</p>
                <p class="font-semibold">{{ $workflow->created_at->format('d-m-Y H:i') }}</p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Laatst aangepast</p>
                <p class="font-semibold">{{ $workflow->updated_at->format('d-m-Y H:i') }}</p>
            </div>
        </div>

        <div class="border-t pt-6">
            <h2 class="font-bold text-lg mb-2">Beschrijving</h2>
            <p class="text-gray-700">
                {{ $workflow->description ?: 'Geen beschrijving beschikbaar.' }}
            </p>
        </div>

        <div class="border-t mt-6 pt-6">
            <h2 class="font-bold text-lg mb-3">Gekoppelde nodes</h2>

            @forelse($workflow->workflowNodes as $workflowNode)
                <div class="bg-gray-50 border rounded-lg p-4 mb-3">
                    <p class="font-semibold">
                        {{ $workflowNode->node?->name ?? 'Onbekende node' }}
                    </p>
                    <p class="text-sm text-gray-500">
                        Node key: {{ $workflowNode->node_key }}
                    </p>
                </div>
            @empty
                <p class="text-gray-500">
                    Er zijn nog geen nodes gekoppeld aan deze workflow.
                    Gebruik later de Workflow Builder om nodes toe te voegen.
                </p>
            @endforelse
        </div>

    </div>
</div>

</body>
</html>
