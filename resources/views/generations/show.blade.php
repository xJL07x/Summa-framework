
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Generation #{{ $generation->id }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">

<div class="max-w-5xl mx-auto px-6 py-10">

    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Generation #{{ $generation->id }}
            </h1>

            <p class="text-gray-500 mt-1">
                Details van je generatie
            </p>
        </div>

        <a href="{{ route('generations.index') }}"
           class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded-lg">
            Terug
        </a>
    </div>

    <div class="bg-white rounded-xl shadow p-6 space-y-6">

        <!-- Status -->
        <div>
            <h2 class="font-semibold text-gray-700">Status</h2>

            <span class="inline-block mt-2 px-3 py-1 rounded-full text-sm
                {{ $generation->status === 'completed' ? 'bg-green-100 text-green-700' : '' }}
                {{ $generation->status === 'failed' ? 'bg-red-100 text-red-700' : '' }}
                {{ $generation->status === 'running' ? 'bg-blue-100 text-blue-700' : '' }}
                {{ $generation->status === 'queued' ? 'bg-yellow-100 text-yellow-700' : '' }}">

                {{ ucfirst($generation->status) }}
            </span>
        </div>

        <!-- Workflow -->
        <div>
            <h2 class="font-semibold text-gray-700">Workflow</h2>

            <p class="text-gray-600 mt-1">
                {{ $generation->workflow?->name ?? 'Geen workflow' }}
            </p>
        </div>

        <!-- Prompt -->
        <div>
            <h2 class="font-semibold text-gray-700">Prompt</h2>

            <p class="bg-gray-50 rounded-lg p-4 mt-2 text-gray-700">
                {{ $generation->prompt }}
            </p>
        </div>

        <!-- Generated image -->
        @if($generation->output_path)
            <div>
                <h2 class="font-semibold text-gray-700 mb-3">
                    Gegenereerde afbeelding
                </h2>

                <div class="bg-gray-50 rounded-xl p-4">
                    <img
                        src="{{ asset('storage/' . $generation->output_path) }}"
                        alt="Gegenereerde afbeelding"
                        class="max-w-full h-auto rounded-lg mx-auto"
                    >
                </div>

                <div class="mt-4">
                    <a
                        href="{{ asset('storage/' . $generation->output_path) }}"
                        download
                        class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg"
                    >
                        Afbeelding downloaden
                    </a>
                </div>
            </div>
        @endif

        <!-- Error -->
        @if($generation->error_message)
            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <h2 class="font-semibold text-red-700">
                    Foutmelding
                </h2>

                <p class="text-red-600 mt-1">
                    {{ $generation->error_message }}
                </p>
            </div>
        @endif

        <!-- Execution result -->
        @if($generation->input_data)
            <div>
                <h2 class="font-semibold text-gray-700 mb-2">
                    Uitvoeringsresultaat
                </h2>

                <pre class="bg-gray-900 text-green-300 p-4 rounded-lg overflow-x-auto text-sm">{{ json_encode($generation->input_data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
            </div>
        @endif

        <!-- Dates -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-500">
            <p>
                Aangemaakt:
                {{ $generation->created_at?->format('d-m-Y H:i') }}
            </p>

            <p>
                Laatst bijgewerkt:
                {{ $generation->updated_at?->format('d-m-Y H:i') }}
            </p>
        </div>

    </div>
</div>

</body>
</html>
