<?php

namespace App\Services;

use OpenAI;

class OpenAIService
{
    public function chat($mensaje)
    {
        $client = OpenAI::client(config('services.openai.key'));

        $response = $client->chat()->create([
            'model' => 'o3-mini-2025-01-31', //'gpt-4.1-mini', // o el modelo que uses
            'messages' => [
                ['role' => 'system', 'content' => 'Solo puedes responder preguntas relacionadas con emociones, bienestar, autocuidado.  Si la pregunta no es emocional, responde que no puedes hablar de ese tema. Eres un asistente especializado en emociones.'],
                ['role' => 'user', 'content' => $mensaje],
            ],
        ]);

        return $response->choices[0]->message->content;
    }
}
