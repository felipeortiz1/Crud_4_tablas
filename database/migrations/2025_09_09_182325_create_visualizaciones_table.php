<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('visualizaciones', function (Blueprint $table) {
        $table->id();
        $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
        $table->foreignId('contenido_id')->constrained('contenido')->onDelete('cascade');
        $table->dateTime('fecha_visualizacion');
        $table->integer('minutos_vistos');
        $table->enum('dispositivo', ['mobile', 'tablet', 'smart-tv', 'web', 'consola']);
        $table->boolean('completado');
        $table->integer('calificacion')->nullable();
        $table->integer('progreso_actual')->nullable();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visualizaciones');
    }
};
