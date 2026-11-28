<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// cada 5 minutos revisa si el excel cambio y actualiza el catalogo
// (tiene que estar corriendo php artisan schedule:work)
Schedule::command('insumos:importar --si-cambio')
    ->everyFiveMinutes()
    ->withoutOverlapping()
    ->appendOutputTo(storage_path('logs/importacion.log'));
