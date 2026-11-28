<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // carreras que faltaban de la sede talcahuano
    private array $carreras = [
        'Técnico Universitario en Administración',
        'Técnico Universitario en Automatización Industrial',
        'Técnico Universitario en Educación de Párvulos',
        'Técnico Universitario en Enfermería',
        'Técnico Universitario en Logística',
    ];

    public function up(): void
    {
        $ahora = now();
        foreach ($this->carreras as $nombre) {
            if (! DB::table('carreras')->where('nombre', $nombre)->exists()) {
                DB::table('carreras')->insert(['nombre' => $nombre, 'created_at' => $ahora, 'updated_at' => $ahora]);
            }
        }
    }

    public function down(): void
    {
        DB::table('carreras')->whereIn('nombre', $this->carreras)->delete();
    }
};
