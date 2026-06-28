<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. OMITIMOS CREAR PROVEEDORES PORQUE YA EXISTE EN TU SISTEMA
        
        // 2. Tabla de CABECERA DE COMPRAS (La Factura en general)
        Schema::create('compras', function (Blueprint $table) {
            $table->id();
            // Referenciamos a la tabla 'proveedores' que YA EXISTE en tu base de datos
            $table->foreignId('proveedor_id')->constrained('proveedores'); 
            $table->string('numero_factura')->nullable(); // Referencia del papel físico
            $table->date('fecha_compra');
            $table->decimal('total_compra', 10, 2); // Total a pagar
            $table->text('notas')->nullable();
            $table->timestamps();
        });

        // 3. Tabla de DETALLE (Los productos dentro de la factura)
        Schema::create('detalle_compras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('compra_id')->constrained('compras')->onDelete('cascade');
            $table->foreignId('producto_id')->constrained('productos'); // Qué compramos
            $table->integer('cantidad');       // Cuántos
            $table->decimal('costo_unitario', 10, 2); // A cómo nos salió CADA UNO
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('detalle_compras');
        Schema::dropIfExists('compras');
        // No borramos proveedores porque es una tabla antigua de tu sistema
    }
};