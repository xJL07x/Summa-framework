
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workflow Manager</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

<div class="max-w-7xl mx-auto p-8">

    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Workflow Manager</h1>
            <p class="text-gray-500 mt-1">Beheer alle beschikbare AI-workflows.</p>
        </div>

        <a href="{{ route('workflows.create') }}"
           class="bg-indigo-600 text-white px-5 py-3 rounded-lg hover:bg-indigo-700">
            + Nieuwe workflow
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-5">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-gray-600">
            <tr>
                <th class="p-4">Naam</th>
                <th class="p-4">Modality</th>
                <th class="p-4">Nodes</th>
                <th class="p-4">Status</th>
                <th class="p-4">Acties</th>
            </tr>
            </thead>

            <tbody>
            @forelse($workflows as $workflow)
                <tr class="border-t">
                    <td class="p-4">
                        <div class="font-semibold">{{ $workflow->name }}</div>
                        <div class="text-sm text-gray-500">{{ $workflow->slug }}</div>
                    </td>

                    <td class="p-4 capitalize">
                        {{ $workflow->modality }}
                    </td>

                    <td class="p-4">
                        {{ $workflow->workflow_nodes_count }}
                    </td>

                    <td class="p-4">
                        @if($workflow->is_active)
                            <span class="text-green-700 bg-green-100 px-3 py-1 rounded-full text-sm">
                                    Actief
                                </span>
                        @else
                            <span class="text-gray-600 bg-gray-200 px-3 py-1 rounded-full text-sm">
                                    Inactief
                                </span>
                        @endif
                    </td>

                    <td class="p-4">
                        <div class="flex gap-3">
                            <a href="{{ route('workflows.show', $workflow) }}"
                               class="text-blue-600 hover:underline">Bekijken</a>

                            <a href="{{ route('workflows.edit', $workflow) }}"
                               class="text-indigo-600 hover:underline">Bewerken</a>

                            <div class="flex gap-3">
                                <a href="{{ route('workflows.show', $workflow) }}"
                                   class="text-blue-600 hover:underline">Bekijken</a>

                                <a href="{{ route('workflows.builder', $workflow) }}"
                                   class="text-purple-600 hover:underline">Open Builder</a>

                                <a href="{{ route('workflows.edit', $workflow) }}"
                                   class="text-indigo-600 hover:underline">Bewerken</a>

                                <form action="{{ route('workflows.destroy', $workflow) }}"
                                      method="POST"
                                      onsubmit="return confirm('Weet je zeker dat je deze workflow wilt verwijderen?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="text-red-600 hover:underline">
                                        Verwijderen
                                    </button>
                                </form>
                            </div>
                            <form action="{{ route('workflows.destroy', $workflow) }}"
                                  method="POST"
                                  onsubmit="return confirm('Weet je zeker dat je deze workflow wilt verwijderen?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="text-red-600 hover:underline">
                                    Verwijderen
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-8 text-center text-gray-500">
                        Er zijn nog geen workflows aangemaakt.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5 text-gray-500 text-sm">
        Totaal aantal workflows: {{ $workflows->count() }}
    </div>

</div>

</body>
</html>
