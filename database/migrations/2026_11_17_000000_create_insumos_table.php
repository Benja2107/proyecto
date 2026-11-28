<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('insumos', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->unique();
            $table->string('area_codigo')->index();
            $table->string('area_nombre');
            $table->string('estante');
            $table->string('nombre');
            $table->integer('stock')->default(0);
            $table->boolean('fungible')->default(false);
            $table->string('valor')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('insumos');
    }
};
