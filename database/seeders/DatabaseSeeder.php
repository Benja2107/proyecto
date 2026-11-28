<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // usuarios de prueba
    public function run(): void
    {
        User::updateOrCreate(['email' => 'encargado.prueba@ucsc.cl'], [
            'name' => 'Encargado de Prueba',
            'rut' => '11111111-1',
            'rol' => User::ENCARGADO,
            'password' => '11111111-1',
        ]);

        User::updateOrCreate(['email' => 'docente.prueba@ucsc.cl'], [
            'name' => 'Docente de Prueba',
            'rut' => '22222222-2',
            'rol' => User::DOCENTE,
            'password' => '22222222-2',
        ]);
    }
}
