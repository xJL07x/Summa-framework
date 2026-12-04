
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workflow Builder - {{ $workflow->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

<div class="max-w-7xl mx-auto p-6">

    <div class="flex flex-wrap justify-between items-center gap-4 mb-8">
        <div>
            <a href="{{ route('workflows.index') }}"
               class="text-blue-600 hover:underline">
                ← Terug naar workflows
            </a>

            <h1 class="text-3xl font-bold mt-2">
                Workflow Builder
            </h1>

            <p class="text-gray-500">
                {{ $workflow->name }} · {{ ucfirst($workflow->modality) }}
            </p>
        </div>

        <span class="px-4 py-2 rounded-full bg-blue-100 text-blue-700">
            {{ $workflow->workflowNodes->count() }} nodes
        </span>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-4">
            <ul class="list-disc ml-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Node toevoegen -->
        <section class="bg-white rounded-xl shadow p-6">
            <h2 class="text-xl font-bold mb-4">Node toevoegen</h2>

            @if($availableNodes->isEmpty())
                <p class="text-gray-500">
                    Er zijn nog geen actieve nodes beschikbaar.
                    Maak eerst nodes aan via Node Manager.
                </p>
            @else
                <form method="POST"
                      action="{{ route('workflows.builder.nodes.add', $workflow) }}"
                      class="space-y-4">
                    @csrf

                    <div>
                        <label class="block font-medium mb-1">
                            Selecteer een node
                        </label>

                        <select name="node_id" required
                                class="w-full border rounded-lg p-3">
                            <option value="">Kies een node</option>

                            @foreach($availableNodes as $node)
                                <option value="{{ $node->id }}">
                                    {{ $node->name }} ({{ $node->type }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-medium mb-1">
                            Configuratie (JSON)
                        </label>

                        <textarea name="configuration"
                                  rows="4"
                                  placeholder='{"steps": 30, "width": 1024}'
                                  class="w-full border rounded-lg p-3 font-mono text-sm"></textarea>

                        <p class="text-sm text-gray-500 mt-1">
                            Optioneel. Vul instellingen in als geldige JSON.
                        </p>
                    </div>

                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">
                        Node toevoegen
                    </button>
                </form>
            @endif
        </section>

        <!-- Nodes verbinden -->
        <section class="bg-white rounded-xl shadow p-6">
            <h2 class="text-xl font-bold mb-4">Nodes verbinden</h2>

            @if($workflow->workflowNodes->count() < 2)
                <p class="text-gray-500">
                    Voeg minimaal twee nodes toe om een verbinding te maken.
                </p>
            @else
                <form method="POST"
                      action="{{ route('workflows.builder.connections.add', $workflow) }}"
                      class="space-y-4">
                    @csrf

                    <div>
                        <label class="block font-medium mb-1">
                            Van node
                        </label>

                        <select name="from_node_id" required
                                class="w-full border rounded-lg p-3">
                            <option value="">Selecteer startnode</option>

                            @foreach($workflow->workflowNodes as $workflowNode)
                                <option value="{{ $workflowNode->id }}">
                                    {{ $workflowNode->node->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-medium mb-1">
                            Naar node
                        </label>

                        <select name="to_node_id" required
                                class="w-full border rounded-lg p-3">
                            <option value="">Selecteer eindnode</option>

                            @foreach($workflow->workflowNodes as $workflowNode)
                                <option value="{{ $workflowNode->id }}">
                                    {{ $workflowNode->node->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-medium mb-1">
                                Output (optioneel)
                            </label>
                            <input name="source_output"
                                   class="w-full border rounded-lg p-3"
                                   placeholder="image">
                        </div>

                        <div>
                            <label class="block font-medium mb-1">
                                Input (optioneel)
                            </label>
                            <input name="target_input"
                                   class="w-full border rounded-lg p-3"
                                   placeholder="prompt">
                        </div>
                    </div>

                    <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded-lg">
                        Verbinding maken
                    </button>
                </form>
            @endif
        </section>

    </div>

    <!-- Workflow overzicht -->
    <section class="bg-white rounded-xl shadow p-6 mt-6">
        <h2 class="text-xl font-bold mb-5">Workflow overzicht</h2>

        @forelse($workflow->workflowNodes as $workflowNode)
            <div class="border rounded-lg p-4 mb-4">

                <div class="flex flex-wrap justify-between items-start gap-3">
                    <div>
                        <h3 class="font-bold text-lg">
                            {{ $workflowNode->node->name }}
                        </h3>

                        <p class="text-sm text-gray-500">
                            Type: {{ $workflowNode->node->type }}
                        </p>

                        <p class="text-xs text-gray-400 mt-1">
                            Key: {{ $workflowNode->node_key }}
                        </p>
                    </div>

                    <form method="POST"
                          action="{{ route('workflows.builder.nodes.remove', [$workflow, $workflowNode]) }}"
                          onsubmit="return confirm('Weet je zeker dat je deze node wilt verwijderen?')">
                        @csrf
                        @method('DELETE')

                        <button class="text-red-600 hover:text-red-800">
                            Node verwijderen
                        </button>
                    </form>
                </div>

                @if($workflowNode->configuration)
                    <div class="mt-3">
                        <p class="font-medium text-sm mb-1">Configuratie</p>
                        <pre class="bg-gray-100 p-3 rounded text-sm overflow-x-auto">{{ json_encode($workflowNode->configuration, JSON_PRETTY_PRINT) }}</pre>
                    </div>
                @endif

            </div>
        @empty
            <p class="text-gray-500">
                Deze workflow bevat nog geen nodes.
            </p>
        @endforelse
    </section>

    <!-- Verbindingen overzicht -->
    <section class="bg-white rounded-xl shadow p-6 mt-6">
        <h2 class="text-xl font-bold mb-5">Verbindingen</h2>

        @php
            $connections = $workflow->workflowNodes
                ->flatMap(fn ($item) => $item->outgoingConnections);
        @endphp

        @forelse($connections as $connection)
            <div class="flex flex-wrap justify-between items-center gap-3 border rounded-lg p-4 mb-3">
                <div>
                    <span class="font-medium">
                        {{ $connection->fromNode->node->name }}
                    </span>

                    <span class="text-blue-600 mx-2">→</span>

                    <span class="font-medium">
                        {{ $connection->toNode->node->name }}
                    </span>

                    @if($connection->source_output || $connection->target_input)
                        <p class="text-sm text-gray-500 mt-1">
                            {{ $connection->source_output ?? 'Geen output' }}
                            →
                            {{ $connection->target_input ?? 'Geen input' }}
                        </p>
                    @endif
                </div>

                <form method="POST"
                      action="{{ route('workflows.builder.connections.remove', [$workflow, $connection]) }}"
                      onsubmit="return confirm('Verbinding verwijderen?')">
                    @csrf
                    @method('DELETE')

                    <button class="text-red-600 hover:text-red-800">
                        Verwijderen
                    </button>
                </form>
            </div>
        @empty
            <p class="text-gray-500">
                Er zijn nog geen verbindingen gemaakt.
            </p>
        @endforelse
    </section>

</div>

</body>
</html>
