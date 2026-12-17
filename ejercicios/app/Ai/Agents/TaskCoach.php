<?php

// Lección 8. Laravel AI SDK (paquete laravel/ai). Se crea con:
//   php artisan make:agent TaskCoach --structured
// Necesita la clave de un proveedor en .env (por ejemplo ANTHROPIC_API_KEY). Nunca la subas al repositorio.

namespace App\Ai\Agents;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Promptable;
use Stringable;

class TaskCoach implements Agent, HasStructuredOutput
{
    use Promptable;

    /** Las instrucciones fijas del agente: su papel y sus límites. */
    public function instructions(): Stringable|string
    {
        return 'Recibes una lista de tareas pendientes. Elige cuál conviene hacer primero '
            .'y explica por qué en una frase corta. Elige solo entre las tareas de la lista.';
    }

    /** La forma exacta de la respuesta: así el código recibe datos, no un párrafo libre. */
    public function schema(JsonSchema $schema): array
    {
        return [
            'first' => $schema->string()->required(),
            'reason' => $schema->string()->required(),
        ];
    }
}
