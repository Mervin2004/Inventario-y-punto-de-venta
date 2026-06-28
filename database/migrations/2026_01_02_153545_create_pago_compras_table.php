<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('pago_compras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('compra_id')->constrained('compras')->onDelete('cascade');
            $table->decimal('monto', 10, 2);
            $table->date('fecha_pago'); // Cuándo se hizo el abono
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pago_compras');
    }
};