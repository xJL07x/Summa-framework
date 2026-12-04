
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nieuwe node - Framework AI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">

<div class="max-w-4xl mx-auto p-8">

    <a href="{{ route('nodes.index') }}" class="text-blue-600">
        ← Terug naar Node Manager
    </a>

    <h1 class="text-3xl font-bold mt-6">Nieuwe node toevoegen</h1>
    <p class="text-gray-500 mb-8">Registreer een nieuwe bouwsteen voor het AI-framework.</p>

    @if($errors->any())
        <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('nodes.store') }}" method="POST"
          class="bg-white rounded-xl shadow p-8 space-y-6">

        @csrf

        <div>
            <label class="block font-medium mb-2">Naam</label>
            <input type="text" name="name"
                   value="{{ old('name') }}"
                   placeholder="Bijvoorbeeld: Text-to-Image"
                   required
                   class="w-full border rounded-lg p-3">
        </div>

        <div>
            <label class="block font-medium mb-2">Type</label>
            <select name="type" required class="w-full border rounded-lg p-3">
                <option value="">Selecteer een type</option>

                @foreach(['input', 'ai_model', 'process', 'output'] as $type)
                    <option value="{{ $type }}" @selected(old('type') === $type)>
                        {{ $type }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-medium mb-2">Vereiste capability</label>
            <input type="text" name="required_capability"
                   value="{{ old('required_capability') }}"
                   placeholder="Bijvoorbeeld: text-to-image"
                   class="w-full border rounded-lg p-3">
        </div>

        <div>
            <label class="block font-medium mb-2">Input schema (JSON)</label>
            <textarea name="input_schema" rows="5"
                      placeholder='{"prompt":{"type":"string","required":true}}'
                      class="w-full border rounded-lg p-3 font-mono text-sm">{{ old('input_schema') }}</textarea>
        </div>

        <div>
            <label class="block font-medium mb-2">Output schema (JSON)</label>
            <textarea name="output_schema" rows="5"
                      placeholder='{"image":{"type":"string"}}'
                      class="w-full border rounded-lg p-3 font-mono text-sm">{{ old('output_schema') }}</textarea>
        </div>

        <div>
            <label class="block font-medium mb-2">Configuratie schema (JSON)</label>
            <textarea name="config_schema" rows="5"
                      placeholder='{"width":{"type":"integer","default":1024}}'
                      class="w-full border rounded-lg p-3 font-mono text-sm">{{ old('config_schema') }}</textarea>
        </div>

        <label class="flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1"
                @checked(old('is_active', true))>
            Node is actief
        </label>

        <div class="flex gap-3">
            <button type="submit"
                    class="bg-blue-600 text-white px-6 py-3 rounded-lg">
                Node opslaan
            </button>

            <a href="{{ route('nodes.index') }}"
               class="bg-gray-200 px-6 py-3 rounded-lg">
                Annuleren
            </a>
        </div>

    </form>

</div>

</body>
</html>
