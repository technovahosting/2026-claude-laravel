<?php

// Lección 8. Probar un agente SIN llamar al proveedor: fake() devuelve la respuesta que tú digas.
// No gasta dinero, no necesita internet y siempre da el mismo resultado.

use App\Ai\Agents\TaskCoach;
use Laravel\Ai\Prompts\AgentPrompt;

test('el agente devuelve la tarea elegida y el motivo', function () {
    TaskCoach::fake([
        ['first' => 'Pagar la luz', 'reason' => 'Vence hoy.'],
    ])->preventStrayPrompts();

    $response = (new TaskCoach)->prompt("- Pagar la luz (vence hoy)\n- Ordenar el escritorio");

    expect($response['first'])->toBe('Pagar la luz');
    expect($response['reason'])->toBe('Vence hoy.');

    TaskCoach::assertPrompted(fn (AgentPrompt $prompt) => $prompt->contains('Pagar la luz'));
});
