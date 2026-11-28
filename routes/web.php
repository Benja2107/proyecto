<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExportarStockController;
use App\Http\Controllers\InsumoController;
use App\Models\Insumo;
use App\Models\Solicitud;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

// login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'formulario'])->name('login');
    Route::post('/login', [AuthController::class, 'ingresar']);
});

// rutas con sesion iniciada (docentes y encargado)
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'salir'])->name('logout');

    Route::get('/', function () {
        return view('welcome');
    });

    // {insumo} se busca solo en la tabla "insumos" por su id; si no existe, vuelve al catálogo
    Route::get('/solicitar/{insumo}', function (Insumo $insumo) {
        return view('solicitud', ['item' => $insumo]);
    })->missing(fn () => redirect('/'));

    Route::post('/solicitar/{insumo}', function (Request $request, Insumo $insumo) {
        $cantidad = $request->validate([
            'cantidad' => ['required', 'integer', 'min:1'],
        ])['cantidad'];

        $registrada = DB::transaction(function () use ($insumo, $cantidad, $request) {
            // Descuenta solo si todavía alcanza el stock (evita que dos personas pidan lo mismo a la vez)
            $filas = Insumo::whereKey($insumo->id)
                ->where('stock', '>=', $cantidad)
                ->decrement('stock', $cantidad);

            if ($filas === 0) {
                return false;
            }

            Solicitud::create([
                'insumo_id' => $insumo->id,
                'user_id' => $request->user()->id,
                'cantidad' => $cantidad,
            ]);

            return true;
        });

        if (! $registrada) {
            return back()->withErrors([
                'cantidad' => 'No hay stock suficiente para esa cantidad. Recarga la página para ver el stock actual.',
            ]);
        }

        return redirect('/')->with('exito', "Solicitud registrada: {$cantidad} unidad(es) de {$insumo->nombre}.");
    })->missing(fn () => redirect('/'));

    // solo encargado
    Route::middleware('can:encargado')->group(function () {

        // exportar stock a excel
        Route::get('/exportar-stock', ExportarStockController::class);

        // crud de insumos
        Route::get('/insumos/nuevo', [InsumoController::class, 'create']);
        Route::post('/insumos', [InsumoController::class, 'store']);
        Route::get('/insumos/{insumo}/editar', [InsumoController::class, 'edit'])->missing(fn () => redirect('/'));
        Route::put('/insumos/{insumo}', [InsumoController::class, 'update'])->missing(fn () => redirect('/'));
        Route::delete('/insumos/{insumo}', [InsumoController::class, 'destroy'])->missing(fn () => redirect('/'));
    });
});
