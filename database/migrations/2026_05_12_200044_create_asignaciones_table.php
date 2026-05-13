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
        Schema::create('asignaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prueba_id')->constrained('pruebas')->cascadeOnDelete();
            $table->foreignId('asignado_por')->constrained('users')->cascadeOnDelete();
            $table->string('candidato_nombre');
            $table->string('candidato_email');
            $table->string('token', 64)->unique();
            $table->enum('estado', ['pendiente', 'en_progreso', 'completada', 'vencida'])->default('pendiente');
            $table->timestamp('fecha_limite')->nullable();
            $table->timestamp('iniciada_en')->nullable();
            $table->timestamp('completada_en')->nullable();
            $table->text('notas')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asignaciones');
    }
};
