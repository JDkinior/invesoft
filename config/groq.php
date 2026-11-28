<?php

return [
    'api_key' => env('GROQ_API_KEY'),
    'model' => env('GROQ_MODEL', 'llama-3.1-8b-instant'),
    'base_url' => env('GROQ_BASE_URL', 'https://api.groq.com/openai/v1'),
    'timeout' => env('GROQ_TIMEOUT', 20),
    'temperature' => env('GROQ_TEMPERATURE', 0.2),
];
