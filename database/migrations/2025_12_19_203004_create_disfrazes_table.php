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
    Schema::create('disfrazes', function (Blueprint $table) {
        $table->id();
        $table->string('nombre_disfraz');
        $table->string('talla');
        $table->string('cliente');
        $table->string('telefono');
        $table->date('fecha_devolucion');
        $table->string('estado')->default('Alquilado'); // Alquilado, Devuelto, Atrasado
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disfrazes');
    }
};
