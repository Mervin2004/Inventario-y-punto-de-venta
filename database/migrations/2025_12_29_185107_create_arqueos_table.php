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
    Schema::create('arqueos', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users'); // Quién cerró caja
        $table->timestamp('fecha_cierre');
        
        // Datos del Sistema (Lo que debería haber)
        $table->decimal('total_sistema', 10, 2);     // Total general
        $table->decimal('efectivo_sistema', 10, 2);  // Solo efectivo esperado
        $table->decimal('digital_sistema', 10, 2);   // Zelle, Pago Móvil, etc.

        // Datos Reales (Lo que tú cuentas)
        $table->decimal('efectivo_real', 10, 2);     // Lo que contaste en mano
        
        // Resultado
        $table->decimal('diferencia', 10, 2);        // efectivo_real - efectivo_sistema
        $table->text('observaciones')->nullable();   // Notas si falta dinero
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('arqueos');
    }
};
