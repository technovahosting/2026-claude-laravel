<?php

// Lección 2. Copia estas rutas en routes/web.php de tu proyecto.

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// Ruta simple: una dirección y una función que responde.
Route::get('/hola', function () {
    return 'Hola desde Laravel';
});

// Ruta con parámetro: lo que va entre llaves llega como argumento.
Route::get('/saludo/{nombre}', function (string $nombre) {
    return "Hola, {$nombre}";
});

// Rutas de recurso: una sola línea crea las rutas de listar, crear, guardar, cambiar y borrar.
// Mira el resultado con:  php artisan route:list
Route::resource('tasks', TaskController::class)
    ->only(['index', 'create', 'store', 'update', 'destroy']);
