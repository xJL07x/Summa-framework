
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workflow aanpassen</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

<div class="max-w-3xl mx-auto p-8">

    <a href="{{ route('workflows.index') }}" class="text-indigo-600 hover:underline">
        ← Terug naar workflows
    </a>

    <div class="bg-white rounded-xl shadow p-8 mt-5">
        <h1 class="text-2xl font-bold mb-2">Workflow aanpassen</h1>
        <p class="text-gray-500 mb-6">{{ $workflow->name }}</p>

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('workflows.update', $workflow) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-5">
                <label class="block font-medium mb-2">Naam</label>
                <input type="text"
                       name="name"
                       value="{{ old('name', $workflow->name) }}"
                       required
                       class="w-full border rounded-lg p-3">
            </div>

            <div class="mb-5">
                <label class="block font-medium mb-2">Beschrijving</label>
                <textarea name="description"
                          rows="4"
                          class="w-full border rounded-lg p-3">{{ old('description', $workflow->description) }}</textarea>
            </div>

            <div class="mb-5">
                <label class="block font-medium mb-2">Modality</label>
                <select name="modality" required class="w-full border rounded-lg p-3">
                    <option value="image" @selected(old('modality', $workflow->modality) === 'image')>Image</option>
                    <option value="audio" @selected(old('modality', $workflow->modality) === 'audio')>Audio</option>
                    <option value="video" @selected(old('modality', $workflow->modality) === 'video')>Video</option>
                    <option value="text" @selected(old('modality', $workflow->modality) === 'text')>Text</option>
                </select>
            </div>

            <div class="mb-6">
                <label class="flex items-center gap-2">
                    <input type="checkbox"
                           name="is_active"
                           value="1"
                        @checked(old('is_active', $workflow->is_active))>
                    <span>Workflow actief maken</span>
                </label>
            </div>

            <button type="submit"
                    class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700">
                Wijzigingen opslaan
            </button>
        </form>
    </div>

</div>

</body>
</html>
