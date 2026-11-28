<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GroqService
{
    public function chat(array $messages): string
    {
        $model = (string) config('groq.model');
        $deprecated = [
            'llama3-8b-8192' => 'llama-3.1-8b-instant',
            'llama3-70b-8192' => 'llama-3.3-70b-versatile',
        ];
        if (isset($deprecated[$model])) {
            $model = $deprecated[$model];
        }

        $response = Http::withToken(config('groq.api_key'))
            ->timeout((int) config('groq.timeout'))
            ->post(rtrim(config('groq.base_url'), '/') . '/chat/completions', [
                'model' => $model,
                'messages' => $messages,
                'temperature' => (float) config('groq.temperature'),
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', '');
    }
}
