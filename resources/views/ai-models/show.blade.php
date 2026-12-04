
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $aiModel->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">

<div class="max-w-3xl mx-auto p-8">

    <a href="{{ route('ai-models.index') }}" class="text-blue-600">
        ← Terug naar modellen
    </a>

    <div class="bg-white rounded-xl shadow p-8 mt-6">

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">{{ $aiModel->name }}</h1>

            <a href="{{ route('ai-models.edit', $aiModel) }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                Bewerken
            </a>
        </div>

        <div class="space-y-5">

            <div>
                <p class="text-gray-500 text-sm">Provider</p>
                <p class="font-medium">{{ $aiModel->provider ?? '-' }}</p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Model identifier</p>
                <p class="font-medium">{{ $aiModel->model_identifier }}</p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Categorie</p>
                <p class="font-medium">{{ ucfirst($aiModel->modality) }}</p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Adapter key</p>
                <p class="font-medium">{{ $aiModel->adapter_key ?? '-' }}</p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Status</p>
                <p class="font-medium">
                    {{ $aiModel->is_active ? 'Actief' : 'Inactief' }}
                </p>
            </div>

            <div>
                <p class="text-gray-500 text-sm mb-2">Capabilities</p>

                <div class="flex flex-wrap gap-2">
                    @forelse($aiModel->capabilities as $capability)
                        <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-lg">
                            {{ $capability->capability }}
                        </span>
                    @empty
                        <span class="text-gray-500">Geen capabilities ingesteld.</span>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
