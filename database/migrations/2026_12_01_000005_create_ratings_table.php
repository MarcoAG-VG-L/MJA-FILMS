<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('movie_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('score'); // 1 a 5
            $table->text('comment')->nullable();
            $table->timestamps();

            // ÍNDICE ÚNICO: la combinación (user_id, movie_id) no puede repetirse.
            // Así la base de datos garantiza UNA valoración por usuario y película,
            // aunque falle alguna comprobación de la aplicación.
            $table->unique(['user_id', 'movie_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};
