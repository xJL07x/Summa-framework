<?php

return [
    /*
    |--------------------------------------------------------------------------
    | AI Execution Driver
    |--------------------------------------------------------------------------
    |
    | mock = test without real AI models
    | http = send requests to the Python AI runtime
    |
    */

    'execution_driver' => env('AI_EXECUTION_DRIVER', 'mock'),
];
