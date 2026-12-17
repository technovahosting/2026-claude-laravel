<?php

// Lección 4. El nombre real del archivo lo pone artisan con la fecha del día.
// Se aplica con:  php artisan migrate

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Lo que hace la migración. */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('notes')->nullable();
            $table->date('due_on')->nullable();
            $table->boolean('done')->default(false);
            $table->timestamps();          // created_at y updated_at
        });
    }

    /** Cómo se deshace (php artisan migrate:rollback). */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
