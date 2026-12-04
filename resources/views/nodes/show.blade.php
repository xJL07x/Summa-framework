
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $node->name }} - Framework AI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">

<div class="max-w-4xl mx-auto p-8">

    <a href="{{ route('nodes.index') }}" class="text-blue-600">
        ← Terug naar Node Manager
    </a>

    <div class="flex justify-between items-center mt-6 mb-8">
        <div>
            <h1 class="text-3xl font-bold">{{ $node->name }}</h1>
            <p class="text-gray-500">Details van deze node.</p>
        </div>

        <a href="{{ route('nodes.edit', $node) }}"
           class="bg-blue-600 text-white px-5 py-3 rounded-lg">
            Bewerken
        </a>
    </div>

    <div class="bg-white rounded-xl shadow p-8 space-y-6">

        <div>
            <h2 class="font-bold">Naam</h2>
            <p>{{ $node->name }}</p>
        </div>

        <div>
            <h2 class="font-bold">Slug</h2>
            <p>{{ $node->slug }}</p>
        </div>

        <div>
            <h2 class="font-bold">Type</h2>
            <p>{{ $node->type }}</p>
        </div>

        <div>
            <h2 class="font-bold">Vereiste capability</h2>
            <p>{{ $node->required_capability ?? 'Geen' }}</p>
        </div>

        <div>
            <h2 class="font-bold">Status</h2>
            <p>{{ $node->is_active ? 'Actief' : 'Inactief' }}</p>
        </div>

        @foreach([
            'Input schema' => $node->input_schema,
            'Output schema' => $node->output_schema,
            'Configuratie schema' => $node->config_schema
        ] as $label => $schema)

            <div>
                <h2 class="font-bold mb-2">{{ $label }}</h2>

                <pre class="bg-gray-100 rounded-lg p-4 overflow-x-auto text-sm">{{ $schema ? json_encode($schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : 'Geen schema ingesteld.' }}</pre>
            </div>

        @endforeach

        <div>
            <h2 class="font-bold">Aangemaakt op</h2>
            <p>{{ $node->created_at?->format('d-m-Y H:i') }}</p>
        </div>

        <div>
            <h2 class="font-bold">Laatst gewijzigd</h2>
            <p>{{ $node->updated_at?->format('d-m-Y H:i') }}</p>
        </div>

    </div>

</div>

</body>
</html>
