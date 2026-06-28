<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('compras', function (Blueprint $table) {
            // Agregamos el campo monto_pagado después del total
            $table->decimal('monto_pagado', 10, 2)->default(0)->after('total_compra');
        });
    }

    public function down()
    {
        Schema::table('compras', function (Blueprint $table) {
            $table->dropColumn('monto_pagado');
        });
    }
};
