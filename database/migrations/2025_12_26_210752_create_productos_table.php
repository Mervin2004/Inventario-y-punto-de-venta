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
    Schema::create('productos', function (Blueprint $table) {
        $table->id();
        
        // Datos básicos
        $table->string('codigo_barras')->unique()->nullable(); // Fundamental para víveres
        $table->string('nombre');
        $table->text('descripcion')->nullable();
        
        // Precios (Usamos decimal para precisión monetaria, no float)
        $table->decimal('precio_compra', 10, 2); // A cuánto lo compraste
        $table->decimal('precio_venta', 10, 2);  // A cuánto lo vendes
        
        // Stock (Se modificará con las entradas y salidas)
        $table->integer('stock')->default(0); 
        
        // Relación con proveedor
        $table->foreignId('proveedor_id')->constrained('proveedores')->onDelete('cascade');
        
        // La fecha de creación (created_at) servirá como "Fecha añadida al inventario"
        $table->timestamps(); 
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
