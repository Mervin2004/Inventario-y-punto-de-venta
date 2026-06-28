<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        Schema::create('configuracion', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_empresa')->default('Mi Negocio');
            $table->string('rif_nit')->nullable();
            $table->text('direccion')->nullable();
            $table->string('telefono')->nullable();
            $table->string('email')->nullable();
            $table->string('logo')->nullable(); // Ruta de la imagen
            $table->string('moneda')->default('$');
            $table->timestamps();
        });

        // Insertar registro por defecto automáticamente
        DB::table('configuracion')->insert([
            'nombre_empresa' => 'Comercial El Loquito',
            'direccion' => 'Ciudad Perdida',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('configuracion');
    }
};