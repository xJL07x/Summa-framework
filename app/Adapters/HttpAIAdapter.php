<?php

namespace App\Adapters;

use App\Contracts\AIModelAdapter;
use App\Models\AiModel;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class HttpAIAdapter implements AIModelAdapter
{
    public function generate(
        AiModel $model,
        string $capability,
        array $inputs,
        array $configuration
    ): array {
        $url = config('services.ai_runtime.url');

        if (!$url) {
            throw new RuntimeException(
                'AI runtime URL is not configured.'
            );
        }

        $response = Http::timeout(600)
            ->acceptJson()
            ->post(rtrim($url, '/') . '/generate', [
                'model' => [
                    'id' => $model->id,
                    'name' => $model->name,
                    'provider' => $model->provider,
                    'model_identifier' => $model->model_identifier,
                    'adapter_key' => $model->adapter_key,
                    'modality' => $model->modality,
                ],
                'capability' => $capability,
                'inputs' => $inputs,
                'configuration' => $configuration,
            ]);

        if ($response->failed()) {
            throw new RuntimeException(
                'AI runtime error: ' . $response->body()
            );
        }

        $data = $response->json();

        if (!is_array($data) || !isset($data['outputs']) || !is_array($data['outputs'])) {
            throw new RuntimeException(
                'AI runtime returned an invalid response.'
            );
        }

        return $data['outputs'];
    }
}
