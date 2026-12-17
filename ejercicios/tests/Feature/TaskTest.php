<?php

// Lección 7. Pruebas con Pest. Se ejecutan con:  php artisan test
// Cuando protejas las rutas (lección 6), agrega un usuario: $this->actingAs(User::factory()->create())

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;

// Cada prueba empieza con la base de datos limpia.
pest()->use(RefreshDatabase::class);

test('la lista muestra las tareas', function () {
    Task::factory()->create(['title' => 'Comprar pan']);

    $this->get('/tasks')
        ->assertOk()
        ->assertSee('Comprar pan');
});

test('se puede guardar una tarea', function () {
    $this->post('/tasks', ['title' => 'Leer la lección 4'])
        ->assertRedirect('/tasks');

    $this->assertDatabaseHas('tasks', ['title' => 'Leer la lección 4', 'done' => false]);
});

test('el título es obligatorio', function () {
    $this->post('/tasks', ['title' => ''])
        ->assertSessionHasErrors('title');

    $this->assertDatabaseCount('tasks', 0);
});

test('una tarea se puede marcar como hecha', function () {
    $task = Task::factory()->create();

    $this->patch("/tasks/{$task->id}")
        ->assertRedirect('/tasks');

    expect($task->fresh()->done)->toBeTrue();
});
