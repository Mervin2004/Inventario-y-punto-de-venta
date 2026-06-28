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
    Schema::create('proveedores', function (Blueprint $table) {
        $table->id(); // ID autoincremental
        $table->string('nombre'); // Nombre de la empresa o distribuidor
        $table->string('rif_nit')->nullable()->unique(); // Identificación fiscal
        $table->string('telefono')->nullable();
        $table->string('direccion')->nullable();
        $table->timestamps(); // Crea columnas 'created_at' y 'updated_at' automáticas
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proveedores');
    }
};
