<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reserva extends Model
{
    // maximo de unidades por reserva
    public const LIMITE = 10;

    public const ESTADOS = [
        'pendiente' => 'Pendiente',
        'entregada' => 'Entregada',
        'devuelta' => 'Devuelta',
        'cancelada' => 'Cancelada',
    ];

    // horario del pañol: dia de la semana (1 = lunes) => [apertura, cierre]
    public const HORARIO = [
        1 => [10, 19], 2 => [10, 19], 3 => [10, 19], 4 => [10, 19],
        5 => [10, 18],
        6 => [10, 14],
    ];

    protected $fillable = ['user_id', 'carrera_id', 'ramo', 'fecha_necesitada', 'estado'];

    protected function casts(): array
    {
        return ['fecha_necesitada' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function carrera(): BelongsTo
    {
        return $this->belongsTo(Carrera::class);
    }

    public function solicitudes(): HasMany
    {
        return $this->hasMany(Solicitud::class);
    }

    public function totalUnidades(): int
    {
        return $this->solicitudes->sum('cantidad');
    }

    // revisa que la fecha este dentro del horario del pañol, devuelve el error o null
    public static function errorDeHorario(Carbon $fecha): ?string
    {
        if ($fecha->isPast()) {
            return 'Elige una fecha y hora desde ahora en adelante.';
        }

        $horario = self::HORARIO[$fecha->dayOfWeekIso] ?? null;
        if (! $horario) {
            return 'El domingo el pañol está cerrado. Elige de lunes a sábado.';
        }

        [$abre, $cierra] = $horario;
        $minutos = $fecha->hour * 60 + $fecha->minute;
        if ($minutos < $abre * 60 || $minutos > $cierra * 60) {
            return "Ese día el pañol atiende de {$abre}:00 a {$cierra}:00.";
        }

        return null;
    }
}
