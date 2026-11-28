<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // no se dicta en el instituto (no aparece en it.ucsc.cl/carreras)
    public function up(): void
    {
        $id = DB::table('carreras')->where('nombre', 'Técnico Universitario en Electromecánica')->value('id');

        // solo se borra si ninguna reserva la usa
        if ($id && ! DB::table('reservas')->where('carrera_id', $id)->exists()) {
            DB::table('carreras')->where('id', $id)->delete();
        }
    }

    public function down(): void
    {
        //
    }
};
