<?php

namespace App\Console\Commands;

use App\Models\Insumo;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportarInsumos extends Command
{
    protected $signature = 'insumos:importar
        {archivo? : Ruta del Excel (por defecto la del .env)}
        {--fungibles= : Solo la primera vez: JSON antiguo del que copiar el campo fungible}
        {--limpiar : Elimina del catálogo los insumos que ya no están en el Excel}
        {--stock : También reemplaza el stock de los insumos que ya existen con el del Excel}
        {--si-cambio : Solo importa si el Excel cambió desde la última importación (para el horario automático)}';

    protected $description = 'Carga o actualiza el catálogo de insumos desde el Excel del inventario';

    public function handle(): int
    {
        $ruta = $this->resolverRuta($this->argument('archivo') ?: config('inventario.excel'));

        if (! is_file($ruta)) {
            $this->error("No encontré el archivo: {$ruta}");
            return self::FAILURE;
        }

        // si el excel no cambió desde la última vez no se importa nada
        $huella = md5_file($ruta);
        $marca = storage_path('app/inventario.huella');

        if ($this->option('si-cambio') && is_file($marca) && trim(file_get_contents($marca)) === $huella) {
            $this->line('El Excel no cambió, no hay nada que importar.');
            return self::SUCCESS;
        }

        $filas = IOFactory::load($ruta)->getActiveSheet()->toArray(null, true, false, false);

        // cabeceras sin tildes, en minúscula y sin espacios
        $cabeceras = array_map(
            fn ($h) => Str::ascii(mb_strtolower(trim((string) $h))),
            array_shift($filas) ?? []
        );

        $col = function (string $nombre) use ($cabeceras) {
            $i = array_search($nombre, $cabeceras, true);
            return $i === false ? null : $i;
        };

        $iEspacio = $col('espacio fisico');
        $iNombre = $col('item especifico');
        $iCantidad = $col('cantidad');
        $iSku = $col('sku');
        $iFungible = $col('fungible');  // opcional

        if (in_array(null, [$iEspacio, $iNombre, $iCantidad, $iSku], true)) {
            $this->error('Faltan columnas. Necesito: Espacio Físico, Ítem Específico, Cantidad y SKU.');
            $this->line('Encontré: ' . implode(', ', array_filter($cabeceras)));
            return self::FAILURE;
        }

        $celda = fn (array $fila, ?int $i) => $i === null ? '' : trim((string) ($fila[$i] ?? ''));
        $fungiblesViejos = $this->fungiblesDelJson($this->option('fungibles'));

        $res = ['nuevos' => 0, 'actualizados' => 0, 'sin cambios' => 0, 'eliminados en la web' => 0, 'omitidos' => 0];
        $vistos = [];

        DB::transaction(function () use (
            $filas, $celda, $iEspacio, $iNombre, $iCantidad, $iSku, $iFungible,
            $fungiblesViejos, &$res, &$vistos
        ) {
            foreach ($filas as $n => $fila) {
                $linea = $n + 2; // fila en el excel
                $sku = $celda($fila, $iSku);
                $nombre = $celda($fila, $iNombre);

                if ($sku === '' && $nombre === '') {
                    continue; // fila vacía
                }
                if ($sku === '' || $nombre === '') {
                    $this->warn("Fila {$linea}: falta " . ($sku === '' ? 'el SKU' : 'el nombre') . ", se omite ({$nombre}{$sku})");
                    $res['omitidos']++;
                    continue;
                }
                if (isset($vistos[$sku])) {
                    $this->warn("Fila {$linea}: el SKU {$sku} está repetido, se omite");
                    $res['omitidos']++;
                    continue;
                }
                $vistos[$sku] = true;

                $insumo = Insumo::withTrashed()->firstOrNew(['sku' => $sku]);

                // si el encargado lo borró en la web no se vuelve a crear
                if ($insumo->trashed()) {
                    $res['eliminados en la web']++;
                    continue;
                }

                // si la fila no cambió en el excel se salta, asi no se pisa lo editado en la web
                // con --stock se aplica igual
                $huellaFila = md5(json_encode([
                    $celda($fila, $iEspacio), $nombre, $celda($fila, $iFungible),
                ]));
                if ($insumo->exists && $insumo->excel_huella === $huellaFila && ! $this->option('stock')) {
                    $res['sin cambios']++;
                    continue;
                }

                [$estante, $letra] = $this->estante($celda($fila, $iEspacio), $linea);
                $datos = [
                    'area_codigo' => $letra,
                    'area_nombre' => Insumo::AREAS[$letra],
                    'estante' => $estante,
                    'nombre' => Str::ucfirst($nombre),
                    'valor' => Insumo::VALOR, // no se cobra, siempre 0
                ];

                // el stock baja con las solicitudes, del excel solo se toma en insumos nuevos o con --stock
                if (! $insumo->exists || $this->option('stock')) {
                    $datos['stock'] = $this->stock($celda($fila, $iCantidad), $linea);
                }

                $insumo->fill($datos);

                // fungible: primero la columna del excel, despues el json antiguo, si no queda como estaba
                if ($iFungible !== null) {
                    $texto = Str::ascii(mb_strtolower($celda($fila, $iFungible)));
                    $insumo->fungible = in_array($texto, ['si', 's', 'x', '1', 'true', 'yes'], true);
                } elseif (isset($fungiblesViejos[$sku])) {
                    $insumo->fungible = $fungiblesViejos[$sku];
                }

                $esNuevo = ! $insumo->exists;
                $cambio = $insumo->isDirty();
                $insumo->excel_huella = $huellaFila;

                if ($esNuevo) {
                    $res['nuevos']++;
                } elseif ($cambio) {
                    $res['actualizados']++;
                } else {
                    $res['sin cambios']++;
                }

                $insumo->save();
            }
        });

        if (empty($vistos)) {
            $this->error('El Excel no tiene filas válidas, no se cambió nada más.');
            return self::FAILURE;
        }

        if ($this->option('limpiar')) {
            $sobrantes = Insumo::pluck('sku')->diff(array_keys($vistos));
            foreach ($sobrantes->chunk(500) as $lote) {
                Insumo::whereIn('sku', $lote->all())->delete();
            }
            $this->line("Eliminados por no estar en el Excel: {$sobrantes->count()}");
        }

        file_put_contents($marca, $huella);

        $this->info('Importación lista: ' . collect($res)->map(fn ($v, $k) => "{$v} {$k}")->implode(', '));
        return self::SUCCESS;
    }

    // saca el estante del texto, ej: "Pañol, Estante A1"
    private function estante(string $espacio, int $linea): array
    {
        if (preg_match('/estante\s*([A-Za-z0-9]+)/iu', $espacio, $m)) {
            if (! isset(Insumo::AREAS[strtoupper($m[1])[0]])) {
                $this->warn("Fila {$linea}: no reconozco el estante «{$m[1]}», lo dejo en Estante General");
            }
            return Insumo::ubicarEstante($m[1]);
        }

        return Insumo::ubicarEstante(null);
    }

    // deja solo el numero de la cantidad (ej: "19u" queda 19), si no hay numero queda 0
    private function stock(string $texto, int $linea): int
    {
        $n = preg_match('/\d+/', $texto, $m) ? (int) $m[0] : 0;

        if ($texto !== (string) $n) {
            $this->warn("Fila {$linea}: Cantidad «{$texto}» no es un número limpio, se usó {$n}");
        }

        return $n;
    }

    private function fungiblesDelJson(?string $archivo): array
    {
        if (! $archivo) {
            return [];
        }

        $ruta = $this->resolverRuta($archivo);
        if (! is_file($ruta)) {
            $this->warn("No encontré {$ruta}, ignoro --fungibles");
            return [];
        }

        $mapa = [];
        foreach (json_decode(file_get_contents($ruta), true) ?? [] as $r) {
            if (isset($r['sku'])) {
                $mapa[$r['sku']] ??= (bool) ($r['fungible'] ?? false); // si el SKU se repite, vale el primero
            }
        }

        return $mapa;
    }

    private function resolverRuta(string $ruta): string
    {
        // acepta ruta absoluta o relativa al proyecto
        return preg_match('#^([A-Za-z]:[\\\\/]|/|\\\\)#', $ruta) ? $ruta : base_path($ruta);
    }
}
