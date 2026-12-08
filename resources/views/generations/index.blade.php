<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generation History</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

<div class="max-w-6xl mx-auto py-12 px-6">

    <div class="flex justify-between items-center mb-8">
        <h1 class="text-3xl font-bold">Generation History</h1>

        <a href="{{ route('generate.create') }}"
           class="bg-blue-600 text-white px-5 py-3 rounded-lg">
            New generation
        </a>
    </div>

    <div class="bg-white rounded-xl shadow overflow-x-auto">

        <table class="w-full text-left">
            <thead class="bg-gray-50">
            <tr>
                <th class="p-4">ID</th>
                <th class="p-4">Workflow</th>
                <th class="p-4">Prompt</th>
                <th class="p-4">Status</th>
                <th class="p-4">Date</th>
                <th class="p-4">Action</th>
            </tr>
            </thead>

            <tbody>
            @forelse($generations as $generation)
                <tr class="border-t">
                    <td class="p-4">{{ $generation->id }}</td>

                    <td class="p-4">
                        {{ $generation->workflow?->name ?? 'Unknown' }}
                    </td>

                    <td class="p-4">
                        {{ Str::limit($generation->prompt, 50) }}
                    </td>

                    <td class="p-4">
                        {{ ucfirst($generation->status) }}
                    </td>

                    <td class="p-4">
                        {{ $generation->created_at->format('d-m-Y H:i') }}
                    </td>

                    <td class="p-4">
                        <a
                            href="{{ route('generations.show', $generation) }}"
                            class="text-blue-600 hover:underline"
                        >
                            View
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="p-6 text-center text-gray-500">
                        No generations found.
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>

    </div>

</div>

</body>
</html>
