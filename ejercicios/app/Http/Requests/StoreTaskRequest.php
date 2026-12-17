<?php

// Lección 5. Se crea con:  php artisan make:request StoreTaskRequest

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    /** ¿Quién puede enviar este formulario? Por ahora, cualquiera. En la lección 6 se protege la ruta. */
    public function authorize(): bool
    {
        return true;
    }

    /** Las reglas. Si alguna falla, Laravel vuelve al formulario con los errores. */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'due_on' => ['nullable', 'date', 'after_or_equal:today'],
        ];
    }

    /** Mensajes propios (opcional). La clave es campo.regla. */
    public function messages(): array
    {
        return [
            'title.required' => 'Escribe un título para la tarea.',
            'due_on.after_or_equal' => 'La fecha no puede ser anterior a hoy.',
        ];
    }
}
