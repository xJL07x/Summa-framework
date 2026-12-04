
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Planner</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen">

<div class="max-w-5xl mx-auto p-6 md:p-8">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">AI Planner</h1>
        <p class="text-gray-500 mt-2">
            Beschrijf wat je wilt genereren. De Planner zoekt een passende workflow.
        </p>
    </div>

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <section class="bg-white rounded-xl shadow p-6 mb-6">

        <form action="{{ route('planner.store') }}" method="POST">
            @csrf

            <label class="block font-semibold text-gray-700 mb-2">
                Wat wil je maken?
            </label>

            <textarea
                name="prompt"
                rows="5"
                required
                maxlength="5000"
                placeholder="Bijvoorbeeld: Maak een afbeelding van een rode sportauto bij zonsondergang..."
                class="w-full border rounded-lg p-4 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
            >{{ old('prompt', $prompt ?? '') }}</textarea>

            <div class="mt-5">
                <label class="block font-semibold text-gray-700 mb-2">
                    Type generatie
                </label>

                <select
                    name="modality"
                    class="w-full border rounded-lg p-3"
                >
                    <option value="">Automatisch herkennen</option>

                    <option value="image"
                        @selected(old('modality', $selectedModality ?? '') === 'image')>
                        Afbeelding
                    </option>

                    <option value="audio"
                        @selected(old('modality', $selectedModality ?? '') === 'audio')>
                        Audio
                    </option>

                    <option value="video"
                        @selected(old('modality', $selectedModality ?? '') === 'video')>
                        Video
                    </option>

                    <option value="text"
                        @selected(old('modality', $selectedModality ?? '') === 'text')>
                        Tekst
                    </option>
                </select>
            </div>

            <button
                type="submit"
                class="mt-5 bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg"
            >
                Analyseer prompt
            </button>
        </form>

    </section>

    @isset($result)

        <section class="bg-white rounded-xl shadow p-6">

            <div class="flex flex-wrap justify-between items-center gap-3 mb-5">
                <h2 class="text-xl font-bold">Planner resultaat</h2>

                @if($result['status'] === 'ready')
                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                        Plan beschikbaar
                    </span>
                @elseif($result['status'] === 'blocked')
                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                        Aandacht nodig
                    </span>
                @else
                    <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">
                        Geen plan beschikbaar
                    </span>
                @endif
            </div>

            <p class="text-gray-600 mb-5">
                {{ $result['message'] }}
            </p>

            @if($result['modality'])
                <div class="mb-5">
                    <span class="text-gray-500 text-sm">Herkende modality</span>
                    <p class="font-semibold capitalize">
                        {{ $result['modality'] }}
                    </p>
                </div>
            @endif

            @if($result['workflow'])
                <div class="border rounded-lg p-4 mb-5">
                    <h3 class="font-semibold text-lg">Geselecteerde workflow</h3>

                    <p class="mt-2">{{ $result['workflow']->name }}</p>

                    <p class="text-sm text-gray-500 mt-1">
                        {{ $result['workflow']->description }}
                    </p>
                </div>
            @endif

            <div class="mb-6">
                <h3 class="font-semibold text-lg mb-3">
                    Geselecteerde nodes
                </h3>

                @forelse($result['nodes'] as $node)
                    <div class="border rounded-lg p-4 mb-3">

                        <div class="flex flex-wrap justify-between gap-2">
                            <div>
                                <p class="font-semibold">{{ $node['name'] }}</p>
                                <p class="text-sm text-gray-500">
                                    Type: {{ $node['type'] }}
                                </p>
                            </div>

                            @if($node['available'])
                                <span class="text-green-700 text-sm">
                                    Beschikbaar
                                </span>
                            @else
                                <span class="text-red-700 text-sm">
                                    Model ontbreekt
                                </span>
                            @endif
                        </div>

                        @if($node['capability'])
                            <p class="text-sm mt-2">
                                Capability: {{ $node['capability'] }}
                            </p>
                        @endif

                        @if($node['model'])
                            <p class="text-sm text-gray-600">
                                AI-model: {{ $node['model'] }}
                            </p>
                        @endif

                    </div>
                @empty
                    <p class="text-gray-500">
                        Er zijn geen nodes geselecteerd.
                    </p>
                @endforelse
            </div>

            <div class="mb-6">
                <h3 class="font-semibold text-lg mb-3">Verbindingen</h3>

                @forelse($result['connections'] as $connection)
                    <div class="bg-gray-50 rounded-lg p-3 mb-2">
                        <p>
                            <strong>{{ $connection['from'] }}</strong>
                            <span class="text-indigo-600 mx-2">→</span>
                            <strong>{{ $connection['to'] }}</strong>
                        </p>

                        @if($connection['output'] || $connection['input'])
                            <p class="text-sm text-gray-500 mt-1">
                                {{ $connection['output'] ?? 'Geen output' }}
                                →
                                {{ $connection['input'] ?? 'Geen input' }}
                            </p>
                        @endif
                    </div>
                @empty
                    <p class="text-gray-500">
                        Deze workflow heeft nog geen verbindingen.
                    </p>
                @endforelse
            </div>

            @if(count($result['issues']) > 0)
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <h3 class="font-semibold text-yellow-800 mb-2">
                        Aandachtspunten
                    </h3>

                    <ul class="list-disc ml-5 text-yellow-800">
                        @foreach($result['issues'] as $issue)
                            <li>{{ $issue }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

        </section>

    @endisset

    <div class="mt-6">
        <a href="{{ route('workflows.index') }}"
           class="text-indigo-600 hover:underline">
            ← Terug naar Workflow Manager
        </a>
    </div>

</div>

</body>
</html>
