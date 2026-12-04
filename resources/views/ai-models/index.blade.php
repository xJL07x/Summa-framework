
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Model Manager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">

<div class="max-w-7xl mx-auto p-8">

    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold">AI Model Manager</h1>
            <p class="text-gray-500">Beheer alle beschikbare AI-modellen.</p>
        </div>

        <a href="{{ route('ai-models.create') }}"
           class="bg-blue-600 text-white px-5 py-3 rounded-lg">
            + AI-model toevoegen
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-5">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow overflow-hidden">

        <table class="w-full text-left">
            <thead class="bg-gray-50">
            <tr>
                <th class="p-4">Naam</th>
                <th class="p-4">Provider</th>
                <th class="p-4">Categorie</th>
                <th class="p-4">Capabilities</th>
                <th class="p-4">Status</th>
                <th class="p-4">Acties</th>
            </tr>
            </thead>

            <tbody>
            @forelse($aiModels as $aiModel)
                <tr class="border-t">
                    <td class="p-4 font-semibold">
                        {{ $aiModel->name }}
                    </td>

                    <td class="p-4">
                        {{ $aiModel->provider ?? '-' }}
                    </td>

                    <td class="p-4">
                        {{ ucfirst($aiModel->modality) }}
                    </td>

                    <td class="p-4">
                        @foreach($aiModel->capabilities as $capability)
                            <span class="inline-block bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm mr-1 mb-1">
                                    {{ $capability->capability }}
                                </span>
                        @endforeach
                    </td>

                    <td class="p-4">
                        @if($aiModel->is_active)
                            <span class="text-green-600">Actief</span>
                        @else
                            <span class="text-red-600">Inactief</span>
                        @endif
                    </td>

                    <td class="p-4">
                        <div class="flex gap-3">
                            <a href="{{ route('ai-models.show', $aiModel) }}"
                               class="text-blue-600">
                                Bekijken
                            </a>

                            <a href="{{ route('ai-models.edit', $aiModel) }}"
                               class="text-orange-600">
                                Bewerken
                            </a>

                            <form action="{{ route('ai-models.destroy', $aiModel) }}"
                                  method="POST"
                                  onsubmit="return confirm('Weet je zeker dat je dit model wilt verwijderen?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="text-red-600">
                                    Verwijderen
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-8 text-center text-gray-500">
                        Er zijn nog geen AI-modellen toegevoegd.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>

    </div>
</div>

</body>
</html>
