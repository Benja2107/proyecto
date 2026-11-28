<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('insumos', function (Blueprint $table) {
            $table->softDeletes();
            // para saber si la fila del excel cambio desde la ultima importacion
            $table->string('excel_huella', 32)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('insumos', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn('excel_huella');
        });
    }
};
