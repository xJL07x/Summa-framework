
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI-model bewerken</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">

<div class="max-w-3xl mx-auto p-8">

    <a href="{{ route('ai-models.index') }}" class="text-blue-600">
        ← Terug naar modellen
    </a>

    <div class="bg-white rounded-xl shadow p-8 mt-6">

        <h1 class="text-2xl font-bold mb-6">AI-model bewerken</h1>

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded mb-5">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('ai-models.update', $aiModel) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-5">
                <label class="block mb-2 font-medium">Modelnaam</label>
                <input type="text" name="name"
                       value="{{ old('name', $aiModel->name) }}"
                       class="w-full border rounded-lg p-3" required>
            </div>

            <div class="mb-5">
                <label class="block mb-2 font-medium">Provider</label>
                <input type="text" name="provider"
                       value="{{ old('provider', $aiModel->provider) }}"
                       class="w-full border rounded-lg p-3">
            </div>

            <div class="mb-5">
                <label class="block mb-2 font-medium">Model identifier</label>
                <input type="text" name="model_identifier"
                       value="{{ old('model_identifier', $aiModel->model_identifier) }}"
                       class="w-full border rounded-lg p-3" required>
            </div>

            <div class="mb-5">
                <label class="block mb-2 font-medium">Categorie</label>
                <select name="modality" class="w-full border rounded-lg p-3" required>
                    @foreach(['image', 'audio', 'video', 'text'] as $modality)
                        <option value="{{ $modality }}"
                            @selected(old('modality', $aiModel->modality) === $modality)>
                            {{ ucfirst($modality) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-5">
                <label class="block mb-2 font-medium">Adapter key</label>
                <input type="text" name="adapter_key"
                       value="{{ old('adapter_key', $aiModel->adapter_key) }}"
                       class="w-full border rounded-lg p-3">
            </div>

            <div class="mb-6">
                <label class="block mb-3 font-medium">Capabilities</label>

                @php
                    $selectedCapabilities = old(
                        'capabilities',
                        $aiModel->capabilities->pluck('capability')->all()
                    );
                @endphp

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

                        <label class="border rounded-lg p-3 flex gap-2 items-center">
                            <input type="checkbox"
                                   name="capabilities[]"
                                   value="{{ $capability }}"
                                @checked(in_array($capability, $selectedCapabilities))>
                            {{ $capability }}
                        </label>

                    @endforeach
                </div>
            </div>

            <button type="submit"
                    class="bg-blue-600 text-white rounded-lg p-3 w-full">
                Wijzigingen opslaan
            </button>

        </form>
    </div>
</div>

</body>
</html>
