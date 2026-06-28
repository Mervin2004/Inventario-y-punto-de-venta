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
    Schema::table('arqueos', function (Blueprint $table) {
        $table->decimal('base_inicial', 10, 2)->default(0)->after('digital_sistema'); // Dinero con el que inicias
        $table->decimal('gastos_efectivo', 10, 2)->default(0)->after('base_inicial'); // Dinero que sacaste
        $table->text('descripcion_gastos')->nullable()->after('observaciones'); // En qué gastaste
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('arqueos', function (Blueprint $table) {
            //
        });
    }
};
