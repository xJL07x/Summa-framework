<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate - Framework AI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

<div class="max-w-3xl mx-auto py-12 px-6">

    <div class="bg-white rounded-xl shadow p-8">
        <h1 class="text-3xl font-bold mb-2">AI Generator</h1>
        <p class="text-gray-500 mb-8">
            Select a workflow and enter your prompt.
        </p>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('generate.store') }}" method="POST">
            @csrf

            <div class="mb-6">
                <label class="block font-semibold mb-2">
                    Select workflow
                </label>

                <select
                    name="workflow_id"
                    required
                    class="w-full border rounded-lg p-3"
                >
                    <option value="">Choose a workflow</option>

                    @foreach ($workflows as $workflow)
                        <option
                            value="{{ $workflow->id }}"
                            @selected(old('workflow_id') == $workflow->id)
                        >
                            {{ $workflow->name }}
                            ({{ ucfirst($workflow->modality) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-6">
                <label class="block font-semibold mb-2">
                    Your prompt
                </label>

                <textarea
                    name="prompt"
                    rows="5"
                    required
                    maxlength="5000"
                    class="w-full border rounded-lg p-3"
                    placeholder="Describe what you want to generate..."
                >{{ old('prompt') }}</textarea>
            </div>

            <button
                type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white rounded-lg p-3 font-semibold"
            >
                Start generation
            </button>
        </form>
    </div>

    <div class="mt-6 text-center">
        <a href="{{ route('generations.index') }}"
           class="text-blue-600 hover:underline">
            View generation history
        </a>
    </div>

</div>

</body>
</html>
