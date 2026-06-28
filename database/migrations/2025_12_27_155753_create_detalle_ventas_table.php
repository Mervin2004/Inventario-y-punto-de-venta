<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('detalle_ventas', function (Blueprint $table) {
            $table->id();
            
            // Si borramos la venta, se borran sus detalles (cascade)
            $table->foreignId('venta_id')->constrained('ventas')->onDelete('cascade');
            
            // Relacionamos con el producto
            $table->foreignId('producto_id')->constrained('productos');
            
            $table->integer('cantidad');
            
            // Guardamos el precio al momento de la venta (por si el producto sube de precio después)
            $table->decimal('precio_unitario', 10, 2);
            $table->decimal('subtotal', 10, 2);
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('detalle_ventas');
    }
};