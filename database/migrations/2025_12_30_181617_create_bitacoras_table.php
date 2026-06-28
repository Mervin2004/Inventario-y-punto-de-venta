<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('bitacoras', function (Blueprint $table) {
            $table->id();
            
            // Relación con tu tabla 'users' existente
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null'); 

            $table->string('accion');        // Ej: "Cierre de Caja", "Eliminar Usuario"
            $table->text('detalles')->nullable(); // Ej: "Monto total: $500"
            $table->string('ip_address')->nullable();
            $table->string('navegador')->nullable(); // Info del dispositivo
            
            $table->timestamps(); // created_at será la fecha del evento
        });
    }

    public function down()
    {
        Schema::dropIfExists('bitacoras');
    }
};