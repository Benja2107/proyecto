<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Insumo extends Model
{
    use SoftDeletes;

    protected $table = 'insumos';

    /** Área según la letra del estante (A1, B3, HP...). */
    public const AREAS = [
        'A' => 'Electrónica',
        'B' => 'Electricidad y Automatización',
        'C' => 'Refrigeración',
        'D' => 'Misceláneos',
        'E' => 'Maletas y Maquinaria',
        'F' => 'Herramientas Eléctricas',
        'G' => 'Construcción',
        'H' => 'Topografía y EPP',
    ];

    // devuelve el estante y la letra del área, ej: A1 queda como Estante A1 en el área A
    // si viene vacío o no se reconoce queda en Estante General
    public static function ubicarEstante(?string $codigo): array
    {
        $codigo = strtoupper(trim((string) $codigo));

        if ($codigo !== '' && isset(self::AREAS[$codigo[0]])) {
            return ["Estante {$codigo}", $codigo[0]];
        }

        return ['Estante General', 'G'];
    }

    // codigo del estante para el formulario (ej: A1)
    public function getCodigoEstanteAttribute(): string
    {
        return $this->estante === 'Estante General' ? '' : trim(str_ireplace('Estante', '', $this->estante));
    }

    // los insumos no se cobran
    public const VALOR = '0';

    // con esta cantidad o menos es poco stock
    public const POCO_STOCK = 3;

    protected $fillable = [
        'sku', 'area_codigo', 'area_nombre', 'estante',
        'nombre', 'stock', 'fungible', 'valor',
    ];

    protected function casts(): array
    {
        return [
            'stock' => 'integer',
            'fungible' => 'boolean',
        ];
    }

    /** Se calcula con el stock, así nunca queda desactualizado. */
    protected function estado(): Attribute
    {
        return Attribute::get(fn () => match (true) {
            $this->stock <= 0 => 'Agotado',
            $this->stock <= self::POCO_STOCK => 'Poco Stock',
            default => 'Disponible',
        });
    }

    // filtro por estado del stock: disponible, poco, agotado o reponer
    public function scopeSegunStock(Builder $q, ?string $estado): Builder
    {
        return match ($estado) {
            'disponible' => $q->where('stock', '>', self::POCO_STOCK),
            'poco' => $q->whereBetween('stock', [1, self::POCO_STOCK]),
            'agotado' => $q->where('stock', '<=', 0),
            'reponer' => $q->where('stock', '<=', self::POCO_STOCK),
            default => $q,
        };
    }
}
