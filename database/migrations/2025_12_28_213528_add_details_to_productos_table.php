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
        Schema::table('productos', function (Blueprint $table) {
            
            // 1. Validar si existe 'categoria_id' antes de crearla
            if (!Schema::hasColumn('productos', 'categoria_id')) {
                $table->foreignId('categoria_id')
                      ->nullable()
                      ->constrained('categorias')
                      ->onDelete('set null');
            }
            
            // 2. Validar si existe 'stock_minimo'
            if (!Schema::hasColumn('productos', 'stock_minimo')) {
                $table->integer('stock_minimo')->default(5);
            }
            
            // 3. Validar si existe 'precio_compra' (Aquí fue donde falló antes)
            if (!Schema::hasColumn('productos', 'precio_compra')) {
                $table->decimal('precio_compra', 10, 2)->default(0);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('productos', function (Blueprint $table) {
            // Eliminamos las columnas si existen (para poder hacer rollback)
            if (Schema::hasColumn('productos', 'categoria_id')) {
                $table->dropForeign(['categoria_id']);
                $table->dropColumn('categoria_id');
            }
            if (Schema::hasColumn('productos', 'stock_minimo')) {
                $table->dropColumn('stock_minimo');
            }
            if (Schema::hasColumn('productos', 'precio_compra')) {
                $table->dropColumn('precio_compra');
            }
        });
    }
};