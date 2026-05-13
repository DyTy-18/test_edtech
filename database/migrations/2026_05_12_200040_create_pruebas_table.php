<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pruebas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descripcion')->nullable();
            $table->enum('nivel', ['pasante', 'junior', 'semi-senior', 'senior'])->default('pasante');
            $table->unsignedSmallInteger('duracion_minutos')->default(120);
            $table->json('tags')->nullable();
            $table->json('contenido')->nullable();
            $table->enum('estado', ['borrador', 'publicada', 'archivada'])->default('borrador');
            $table->foreignId('creado_por')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pruebas');
    }
};
