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
    Schema::table('configuracion', function (Blueprint $table) {
        // Agregamos la tasa de cambio después de la moneda, por defecto en 1.00
        $table->decimal('tasa_cambio', 10, 2)->default(1.00)->after('moneda');
    });
}

public function down()
{
    Schema::table('configuracion', function (Blueprint $table) {
        $table->dropColumn('tasa_cambio');
    });
}
};
