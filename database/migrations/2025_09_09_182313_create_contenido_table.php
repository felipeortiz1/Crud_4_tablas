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
    Schema::create('contenido', function (Blueprint $table) {
        $table->id();
        $table->string('titulo', 200);
        $table->enum('tipo', ['pelicula', 'serie', 'documental']);
        $table->string('genero', 100);
        $table->date('año_lanzamiento');
        $table->integer('duracion_minutos');
        $table->foreignId('clasificacion_id')->constrained('clasificacion')->onDelete('cascade');
        $table->date('fecha_agregado');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contenido');
    }
};
