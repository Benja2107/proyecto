<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // esta carrera no se dicta en talcahuano
    public function up(): void
    {
        $id = DB::table('carreras')->where('nombre', 'Técnico Universitario en Electromecánica')->value('id');

        // solo si no hay reservas con ella
        if ($id && ! DB::table('reservas')->where('carrera_id', $id)->exists()) {
            DB::table('carreras')->where('id', $id)->delete();
        }
    }

    public function down(): void
    {
        //
    }
};
