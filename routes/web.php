<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\ExportarStockController;
use App\Http\Controllers\InsumoController;
use App\Http\Controllers\ReservaController;
use App\Models\Insumo;
use Illuminate\Http\Request;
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
    Route::get('/solicitar/{insumo}', function (Request $request, Insumo $insumo) {
        $carro = $request->session()->get('carro', []);

        return view('solicitud', [
            'item' => $insumo,
            'enCarro' => $carro[$insumo->id] ?? 0,
            'totalCarro' => array_sum($carro),
        ]);
    })->missing(fn () => redirect('/'));

    // carro
    Route::get('/carrito', [CarritoController::class, 'index']);
    Route::post('/carrito/confirmar', [CarritoController::class, 'confirmar']);
    Route::post('/carrito/{insumo}', [CarritoController::class, 'agregar'])->missing(fn () => redirect('/'));
    Route::patch('/carrito/{insumo}', [CarritoController::class, 'actualizar'])->missing(fn () => redirect('/carrito'));
    Route::delete('/carrito/{insumo}', [CarritoController::class, 'quitar'])->missing(fn () => redirect('/carrito'));

    // reservas (el docente ve las suyas, el encargado todas)
    Route::get('/reservas', [ReservaController::class, 'index']);
    Route::post('/reservas/{reserva}/cancelar', [ReservaController::class, 'cancelar']);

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

        // gestion de reservas
        Route::post('/reservas/{reserva}/entregar', [ReservaController::class, 'entregar']);
        Route::post('/reservas/{reserva}/devolver', [ReservaController::class, 'devolver']);
    });
});
