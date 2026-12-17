<?php

// Lección 8. Un trabajo en cola. Se crea con:  php artisan make:job LogPendingTasks
// Se envía a la cola con:  LogPendingTasks::dispatch();
// Lo ejecuta el trabajador:  php artisan queue:work   (composer run dev ya lo arranca)

namespace App\Jobs;

use App\Models\Task;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Attributes\Tries;
use Illuminate\Support\Facades\Log;

#[Tries(3)]          // si falla, se intenta hasta 3 veces
class LogPendingTasks implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        $pendientes = Task::where('done', false)->count();

        Log::info("Tareas pendientes: {$pendientes}");   // queda en storage/logs/laravel.log
    }
}
