<?php

namespace App\Contracts;

use App\Models\AiModel;

interface AIModelAdapter
{
    public function generate(
        AiModel $model,
        string $capability,
        array $inputs,
        array $configuration
    ): array;
}
