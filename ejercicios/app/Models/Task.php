<?php

// Lección 4. Se crea con:  php artisan make:model Task -mf
// (-m crea también la migración, -f la fábrica)

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

// Solo estos campos se pueden llenar con Task::create([...]) o $task->update([...]).
#[Fillable(['title', 'notes', 'due_on', 'done'])]
class Task extends Model
{
    /** @use HasFactory<\Database\Factories\TaskFactory> */
    use HasFactory;

    /** Convierte columnas a tipos de PHP: done será true o false; due_on, una fecha. */
    protected function casts(): array
    {
        return [
            'done' => 'boolean',
            'due_on' => 'date',
        ];
    }
}
