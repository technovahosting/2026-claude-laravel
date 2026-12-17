<?php

// Lección 8. Tareas programadas: se definen aquí, en routes/console.php.
// En tu equipo:   php artisan schedule:work   (revisa cada minuto mientras esté abierto)
// Ver la lista:   php artisan schedule:list

use App\Jobs\LogPendingTasks;
use Illuminate\Support\Facades\Schedule;

// Todos los días a las 08:00 manda el trabajo a la cola.
Schedule::job(new LogPendingTasks)->dailyAt('08:00');
