
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI-model toevoegen</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">

<div class="max-w-3xl mx-auto p-8">

    <a href="{{ route('ai-models.index') }}"
       class="text-blue-600 mb-6 inline-block">
        ← Terug naar modellen
    </a>

    <div class="bg-white rounded-xl shadow p-8">

        <h1 class="text-2xl font-bold mb-2">AI-model toevoegen</h1>
        <p class="text-gray-500 mb-8">
            Registreer een nieuw AI-model binnen het framework.
        </p>

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded mb-5">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('ai-models.store') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label class="block font-medium mb-2">Modelnaam</label>
                <input type="text" name="name"
                       value="{{ old('name') }}"
                       placeholder="Bijvoorbeeld FLUX.1"
                       class="w-full border rounded-lg p-3" required>
            </div>

            <div class="mb-5">
                <label class="block font-medium mb-2">Provider</label>
                <input type="text" name="provider"
                       value="{{ old('provider') }}"
                       placeholder="Bijvoorbeeld Black Forest Labs"
                       class="w-full border rounded-lg p-3">
            </div>

            <div class="mb-5">
                <label class="block font-medium mb-2">Model identifier</label>
                <input type="text" name="model_identifier"
                       value="{{ old('model_identifier') }}"
                       placeholder="Bijvoorbeeld flux.1-dev"
                       class="w-full border rounded-lg p-3" required>
            </div>

            <div class="mb-5">
                <label class="block font-medium mb-2">Categorie</label>

                <select name="modality" class="w-full border rounded-lg p-3" required>
                    <option value="">Selecteer een categorie</option>
                    <option value="image" @selected(old('modality') === 'image')>Afbeeldingen</option>
                    <option value="audio" @selected(old('modality') === 'audio')>Audio</option>
                    <option value="video" @selected(old('modality') === 'video')>Video</option>
                    <option value="text" @selected(old('modality') === 'text')>Tekst</option>
                </select>
            </div>

            <div class="mb-5">
                <label class="block font-medium mb-2">Adapter key</label>
                <input type="text" name="adapter_key"
                       value="{{ old('adapter_key') }}"
                       placeholder="Bijvoorbeeld flux_adapter"
                       class="w-full border rounded-lg p-3">
            </div>

            <div class="mb-6">
                <label class="block font-medium mb-3">Capabilities</label>

                <div class="grid grid-cols-2 gap-3">
                    @foreach([
                        'text-to-image',
                        'image-to-image',
                        'text-to-video',
                        'image-to-video',
                        'text-to-speech',
                        'speech-to-text',
                        'text-generation',
                        'translation'
                    ] as $capability)

                        <label class="flex items-center gap-2 border rounded-lg p-3">
                            <input type="checkbox"
                                   name="capabilities[]"
                                   value="{{ $capability }}"
                                @checked(in_array($capability, old('capabilities', [])))>

                            {{ $capability }}
                        </label>

                    @endforeach
                </div>
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 text-white p-3 rounded-lg font-semibold">
                AI-model opslaan
            </button>

        </form>
    </div>
</div>

</body>
</html>
