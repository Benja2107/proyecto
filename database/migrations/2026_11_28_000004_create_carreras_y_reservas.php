<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carreras', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->timestamps();
        });

        // carreras del instituto
        $ahora = now();
        DB::table('carreras')->insert(array_map(fn ($nombre) => [
            'nombre' => $nombre, 'created_at' => $ahora, 'updated_at' => $ahora,
        ], [
            'Ingeniería de Ejecución en Informática',
            'Técnico Universitario en Construcción',
            'Técnico Universitario en Electricidad Industrial',
            'Técnico Universitario en Electromecánica',
            'Técnico Universitario en Refrigeración y Climatización Industrial',
        ]));

        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('carrera_id')->constrained('carreras');
            $table->string('ramo');
            $table->dateTime('fecha_necesitada');
            $table->string('estado')->default('pendiente'); // pendiente, entregada, devuelta o cancelada
            $table->timestamps();
        });

        // cada solicitud pasa a ser una linea de la reserva
        Schema::table('solicitudes', function (Blueprint $table) {
            $table->foreignId('reserva_id')->nullable()->after('id')->constrained('reservas')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('solicitudes', function (Blueprint $table) {
            $table->dropConstrainedForeignId('reserva_id');
        });
        Schema::dropIfExists('reservas');
        Schema::dropIfExists('carreras');
    }
};
