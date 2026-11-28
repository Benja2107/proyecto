<?php

namespace App\Http\Controllers;

use App\Models\Insumo;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// descarga el stock actual en excel
// con ?solo=reponer descarga solo los agotados y los con poco stock
class ExportarStockController extends Controller
{
    private const CABECERAS = ['Espacio Físico', 'Ítem Específico', 'Cantidad', 'Valor', 'SKU', 'Fungible', 'Área', 'Estado'];

    // colores de la columna estado
    private const COLORES = ['Agotado' => 'FFFDE2E2', 'Poco Stock' => 'FFFEF3C7'];

    public function __invoke(Request $request)
    {
        $reponer = $request->query('solo') === 'reponer';

        $insumos = Insumo::query()
            ->when($reponer, fn ($q) => $q->segunStock('reponer'))
            ->orderBy('area_codigo')->orderBy('estante')->orderByRaw('LOWER(nombre)')
            ->get();

        $libro = new Spreadsheet();
        $hoja = $libro->getActiveSheet();
        $hoja->setTitle($reponer ? 'Por reponer' : 'Stock');
        $hoja->fromArray(self::CABECERAS, null, 'A1');

        $fila = 2;
        foreach ($insumos as $insumo) {
            $hoja->fromArray([
                // los de estante general van solo como "Pañol"
                $insumo->estante === 'Estante General' ? 'Pañol' : "Pañol, {$insumo->estante}",
                $insumo->nombre,
                $insumo->stock,
                $insumo->valor,
                $insumo->sku,
                $insumo->fungible ? 'Sí' : 'No',
                $insumo->area_nombre,
                $insumo->estado,
            ], null, "A{$fila}", true);

            if (isset(self::COLORES[$insumo->estado])) {
                $hoja->getStyle("H{$fila}")->getFill()->setFillType('solid')
                    ->getStartColor()->setARGB(self::COLORES[$insumo->estado]);
            }
            $fila++;
        }

        // formato de la hoja
        $ultima = 'H' . max(1, $fila - 1);
        $hoja->getStyle('A1:H1')->getFont()->setBold(true);
        $hoja->freezePane('A2');
        $hoja->setAutoFilter("A1:{$ultima}");
        foreach (range('A', 'H') as $columna) {
            $hoja->getColumnDimension($columna)->setAutoSize(true);
        }

        $nombre = ($reponer ? 'reposicion-panol-' : 'stock-panol-') . now()->format('Y-m-d') . '.xlsx';

        return response()->streamDownload(
            fn () => (new Xlsx($libro))->save('php://output'),
            $nombre,
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        );
    }
}
