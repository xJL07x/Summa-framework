
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Node Manager - Framework AI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">

<div class="max-w-7xl mx-auto p-8">

    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold">Node Manager</h1>
            <p class="text-gray-500">Beheer de bouwstenen van je AI-framework.</p>
        </div>

        <a href="{{ route('nodes.create') }}"
           class="bg-blue-600 text-white px-5 py-3 rounded-lg">
            + Nieuwe node
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50">
            <tr>
                <th class="p-4">Naam</th>
                <th class="p-4">Type</th>
                <th class="p-4">Capability</th>
                <th class="p-4">Status</th>
                <th class="p-4">Acties</th>
            </tr>
            </thead>

            <tbody>
            @forelse($nodes as $node)
                <tr class="border-t">
                    <td class="p-4 font-medium">{{ $node->name }}</td>
                    <td class="p-4">{{ $node->type }}</td>
                    <td class="p-4">{{ $node->required_capability ?? '-' }}</td>
                    <td class="p-4">
                        @if($node->is_active)
                            <span class="text-green-700">Actief</span>
                        @else
                            <span class="text-red-700">Inactief</span>
                        @endif
                    </td>

                    <td class="p-4">
                        <div class="flex gap-3">
                            <a href="{{ route('nodes.show', $node) }}"
                               class="text-blue-600">Bekijken</a>

                            <a href="{{ route('nodes.edit', $node) }}"
                               class="text-yellow-600">Bewerken</a>

                            <form action="{{ route('nodes.destroy', $node) }}"
                                  method="POST"
                                  onsubmit="return confirm('Weet je zeker dat je deze node wilt verwijderen?')">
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
                    <td colspan="5" class="p-8 text-center text-gray-500">
                        Er zijn nog geen nodes toegevoegd.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6 text-sm text-gray-500">
        Totaal aantal nodes: {{ $nodes->count() }}
    </div>

</div>

</body>
</html>
