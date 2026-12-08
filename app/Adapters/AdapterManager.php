<?php

namespace App\Adapters;

use App\Contracts\AIModelAdapter;
use RuntimeException;

class AdapterManager
{
    public function resolve(string $adapterKey): AIModelAdapter
    {
        $driver = config('ai.execution_driver', 'mock');

        if ($driver === 'mock') {
            return app(MockAIAdapter::class);
        }

        if ($driver === 'http') {
            return app(HttpAIAdapter::class);
        }

        throw new RuntimeException(
            "Unknown AI execution driver: {$driver}"
        );
    }
}
