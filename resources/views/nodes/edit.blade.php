
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Node aanpassen - Framework AI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">

<div class="max-w-4xl mx-auto p-8">

    <a href="{{ route('nodes.index') }}" class="text-blue-600">
        ← Terug naar Node Manager
    </a>

    <h1 class="text-3xl font-bold mt-6">Node aanpassen</h1>
    <p class="text-gray-500 mb-8">{{ $node->name }}</p>

    @if($errors->any())
        <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('nodes.update', $node) }}" method="POST"
          class="bg-white rounded-xl shadow p-8 space-y-6">

        @csrf
        @method('PUT')

        <div>
            <label class="block font-medium mb-2">Naam</label>
            <input type="text" name="name"
                   value="{{ old('name', $node->name) }}"
                   required class="w-full border rounded-lg p-3">
        </div>

        <div>
            <label class="block font-medium mb-2">Type</label>
            <select name="type" required class="w-full border rounded-lg p-3">
                @foreach(['input', 'ai_model', 'process', 'output'] as $type)
                    <option value="{{ $type }}"
                        @selected(old('type', $node->type) === $type)>
                        {{ $type }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-medium mb-2">Vereiste capability</label>
            <input type="text" name="required_capability"
                   value="{{ old('required_capability', $node->required_capability) }}"
                   class="w-full border rounded-lg p-3">
        </div>

        <div>
            <label class="block font-medium mb-2">Input schema (JSON)</label>
            <textarea name="input_schema" rows="5"
                      class="w-full border rounded-lg p-3 font-mono text-sm">{{ old('input_schema', $node->input_schema ? json_encode($node->input_schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : '') }}</textarea>
        </div>

        <div>
            <label class="block font-medium mb-2">Output schema (JSON)</label>
            <textarea name="output_schema" rows="5"
                      class="w-full border rounded-lg p-3 font-mono text-sm">{{ old('output_schema', $node->output_schema ? json_encode($node->output_schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : '') }}</textarea>
        </div>

        <div>
            <label class="block font-medium mb-2">Configuratie schema (JSON)</label>
            <textarea name="config_schema" rows="5"
                      class="w-full border rounded-lg p-3 font-mono text-sm">{{ old('config_schema', $node->config_schema ? json_encode($node->config_schema, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) : '') }}</textarea>
        </div>

        <label class="flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1"
                @checked(old('is_active', $node->is_active))>
            Node is actief
        </label>

        <div class="flex gap-3">
            <button type="submit"
                    class="bg-blue-600 text-white px-6 py-3 rounded-lg">
                Wijzigingen opslaan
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
