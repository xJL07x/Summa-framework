
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nieuwe workflow</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

<div class="max-w-3xl mx-auto p-8">

    <a href="{{ route('workflows.index') }}" class="text-indigo-600 hover:underline">
        ← Terug naar workflows
    </a>

    <div class="bg-white rounded-xl shadow p-8 mt-5">
        <h1 class="text-2xl font-bold mb-2">Nieuwe workflow</h1>
        <p class="text-gray-500 mb-6">Maak een nieuwe AI-workflow aan.</p>

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('workflows.store') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label class="block font-medium mb-2">Naam</label>
                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Bijvoorbeeld: Image Generation"
                       required
                       class="w-full border rounded-lg p-3">
            </div>

            <div class="mb-5">
                <label class="block font-medium mb-2">Beschrijving</label>
                <textarea name="description"
                          rows="4"
                          placeholder="Beschrijf wat deze workflow doet..."
                          class="w-full border rounded-lg p-3">{{ old('description') }}</textarea>
            </div>

            <div class="mb-5">
                <label class="block font-medium mb-2">Modality</label>
                <select name="modality" required class="w-full border rounded-lg p-3">
                    <option value="">Selecteer modality</option>
                    <option value="image" @selected(old('modality') === 'image')>Image</option>
                    <option value="audio" @selected(old('modality') === 'audio')>Audio</option>
                    <option value="video" @selected(old('modality') === 'video')>Video</option>
                    <option value="text" @selected(old('modality') === 'text')>Text</option>
                </select>
            </div>

            <div class="mb-6">
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="is_active" value="1"
                        @checked(old('is_active', true))>
                    <span>Workflow actief maken</span>
                </label>
            </div>

            <button type="submit"
                    class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700">
                Workflow aanmaken
            </button>
        </form>
    </div>

</div>

</body>
</html>
