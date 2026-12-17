<?php

// Lección 4 y 7. Una fábrica crea registros de mentira para las pruebas:
//   Task::factory()->create();          una tarea
//   Task::factory()->count(5)->create(); cinco

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Task>
 */
class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'notes' => null,
            'due_on' => null,
            'done' => false,
        ];
    }
}
