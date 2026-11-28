<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// comando para sacar la base de datos a un .sql de mysql
class ExportarSql extends Command
{
    protected $signature = 'bd:exportar-sql {archivo=database/panol_ucsc.sql : Donde se guarda el .sql}';

    protected $description = 'Exporta la base de datos a un archivo .sql para MySQL / phpMyAdmin';

    // estas van sin datos
    private array $soloEstructura = ['sessions', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs', 'password_reset_tokens'];

    public function handle(): int
    {
        $tablas = collect(Schema::getTableListing())->map(fn ($t) => preg_replace('/^main\./', '', $t))->sort()->values();

        $sql = [
            '-- Base de datos: `panol_ucsc`',
            '-- Fecha: ' . now()->format('d-m-Y H:i'),
            '',
            'SET NAMES utf8mb4;',
            'SET FOREIGN_KEY_CHECKS = 0;',
            '',
        ];

        foreach ($tablas as $tabla) {
            $sql[] = "-- Estructura de la tabla `{$tabla}`";
            $sql[] = '';
            $sql[] = "DROP TABLE IF EXISTS `{$tabla}`;";
            $sql[] = $this->crearTabla($tabla);
            $sql[] = '';

            $datos = in_array($tabla, $this->soloEstructura) ? [] : $this->datos($tabla);
            if ($datos) {
                $sql[] = "-- Datos de la tabla `{$tabla}`";
                $sql[] = '';
                $sql = array_merge($sql, $datos);
                $sql[] = '';
            }
        }

        $sql[] = 'SET FOREIGN_KEY_CHECKS = 1;';

        $ruta = base_path($this->argument('archivo'));
        file_put_contents($ruta, implode("\n", $sql) . "\n");

        $this->info("Listo: {$ruta} (" . round(filesize($ruta) / 1024) . ' KB, ' . $tablas->count() . ' tablas)');
        return self::SUCCESS;
    }

    private function crearTabla(string $tabla): string
    {
        $columnas = Schema::getColumns($tabla);
        $indices = Schema::getIndexes($tabla);
        $lineas = [];

        foreach ($columnas as $c) {
            $lineas[] = '  ' . $this->columna($c);
        }

        foreach ($indices as $i) {
            $cols = '`' . implode('`, `', $i['columns']) . '`';
            if ($i['primary']) {
                $lineas[] = '  PRIMARY KEY (' . $cols . ')';
                continue;
            }
            $nombre = $i['name'] ?: $tabla . '_' . implode('_', $i['columns']) . ($i['unique'] ? '_unique' : '_index');
            $lineas[] = '  ' . ($i['unique'] ? 'UNIQUE KEY' : 'KEY') . " `{$nombre}` ({$cols})";
        }

        foreach (Schema::getForeignKeys($tabla) as $f) {
            $nombre = $tabla . '_' . implode('_', $f['columns']) . '_foreign';
            $linea = "  CONSTRAINT `{$nombre}` FOREIGN KEY (`" . implode('`, `', $f['columns']) . "`) REFERENCES `{$f['foreign_table']}` (`" . implode('`, `', $f['foreign_columns']) . '`)';
            if ($f['on_delete'] && strtolower($f['on_delete']) !== 'no action') {
                $linea .= ' ON DELETE ' . strtoupper($f['on_delete']);
            }
            $lineas[] = $linea;
        }

        return "CREATE TABLE `{$tabla}` (\n" . implode(",\n", $lineas) . "\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    }

    // paso los tipos de sqlite a los de mysql
    private function columna(array $c): string
    {
        $nombre = $c['name'];
        $tipo = strtolower($c['type_name']);

        $sqlTipo = match (true) {
            $c['auto_increment'] => 'BIGINT UNSIGNED',
            $tipo === 'integer' && (str_ends_with($nombre, '_id') || $nombre === 'id') => 'BIGINT UNSIGNED',
            $tipo === 'integer' => 'INT',
            $tipo === 'tinyint' => 'TINYINT(1)',
            $tipo === 'text' => 'LONGTEXT',
            $tipo === 'datetime' => 'DATETIME',
            $tipo === 'date' => 'DATE',
            in_array($tipo, ['numeric', 'decimal', 'float', 'real', 'double']) => 'DECIMAL(10,2)',
            default => 'VARCHAR(255)',
        };

        $linea = "`{$nombre}` {$sqlTipo}" . ($c['nullable'] ? ' NULL' : ' NOT NULL');

        if ($c['auto_increment']) {
            return $linea . ' AUTO_INCREMENT';
        }

        if ($c['default'] !== null && $sqlTipo !== 'LONGTEXT') {
            $defecto = trim($c['default'], "'\"");
            $linea .= strtoupper($defecto) === 'CURRENT_TIMESTAMP' ? ' DEFAULT CURRENT_TIMESTAMP' : ' DEFAULT ' . $this->valor($defecto);
        } elseif ($c['nullable']) {
            $linea .= ' DEFAULT NULL';
        }

        return $linea;
    }

    private function datos(string $tabla): array
    {
        $filas = DB::table($tabla)->get()->map(fn ($f) => (array) $f);
        if ($filas->isEmpty()) {
            return [];
        }

        $columnas = '`' . implode('`, `', array_keys($filas->first())) . '`';
        $sql = [];

        // de a 100 filas por insert
        foreach ($filas->chunk(100) as $grupo) {
            $valores = $grupo->map(fn ($f) => '(' . implode(', ', array_map([$this, 'valor'], $f)) . ')')->implode(",\n");
            $sql[] = "INSERT INTO `{$tabla}` ({$columnas}) VALUES\n{$valores};";
        }

        return $sql;
    }

    private function valor($v): string
    {
        if ($v === null) {
            return 'NULL';
        }
        if (is_int($v) || is_float($v)) {
            return (string) $v;
        }

        // escapar barra invertida y comillas
        return "'" . str_replace(['\\', "'", "\0"], ['\\\\', "''", ''], (string) $v) . "'";
    }
}
