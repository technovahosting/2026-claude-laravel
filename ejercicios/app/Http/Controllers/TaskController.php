<?php

// Lección 2 (y 4 y 5). Se crea con:
//   php artisan make:controller TaskController --model=Task --resource

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TaskController extends Controller
{
    /** GET /tasks: la lista. */
    public function index(): View
    {
        return view('tasks.index', [
            'tasks' => Task::latest()->get(),
        ]);
    }

    /** GET /tasks/create: el formulario. */
    public function create(): View
    {
        return view('tasks.create');
    }

    /** POST /tasks: guarda. La validación ya ocurrió en StoreTaskRequest. */
    public function store(StoreTaskRequest $request): RedirectResponse
    {
        Task::create($request->validated());

        return redirect()->route('tasks.index')->with('status', 'Tarea guardada.');
    }

    /** PATCH /tasks/{task}: marca como hecha o pendiente. Laravel busca la tarea por su id. */
    public function update(Task $task): RedirectResponse
    {
        $task->update(['done' => ! $task->done]);

        return redirect()->route('tasks.index');
    }

    /** DELETE /tasks/{task}: borra. */
    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return redirect()->route('tasks.index')->with('status', 'Tarea borrada.');
    }
}
