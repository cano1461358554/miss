<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\BarraController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\DetalleVentaController;
use App\Http\Controllers\TipoMovimientoController;
use App\Http\Controllers\MovimientoInventarioController;
use App\Http\Livewire\Pos;

Route::get('/', function () {
    return view('welcome');
});

// Autenticación
Auth::routes();

// Ruta principal después de login
Route::get('/home', [HomeController::class, 'index'])->name('home');

// Rutas protegidas (requieren autenticación)
Route::middleware(['auth'])->group(function () {

    // Dashboard
//    Route::get('/Dashboard', [HomeController::class, 'Dashboard'])->name('Dashboard');

    // CRUD Básico - Solo rutas esenciales
    Route::resource('empresas', EmpresaController::class)->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);
    Route::resource('productos', ProductoController::class)->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);
    Route::resource('barras', BarraController::class)->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);
    Route::resource('users', UserController::class)->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);
    Route::resource('stocks', StockController::class)->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);
    Route::resource('ventas', VentaController::class)->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);
    Route::resource('detalleventa', DetalleVentaController::class)->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);
    Route::resource('tipo-movimientos', TipoMovimientoController::class)->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);
    Route::resource('movimientos-inventario', MovimientoInventarioController::class)->only(['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']);

    // Rutas adicionales mínimas necesarias
    Route::get('stock/inventario', [StockController::class, 'inventario'])->name('stock.inventario');
    Route::post('ventas/procesar', [VentaController::class, 'procesarVenta'])->name('ventas.procesar');
    Route::get('ventas/dia', [VentaController::class, 'ventasDelDia'])->name('ventas.dia');
});

// Ruta de fallback para páginas no encontradas
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});


// routes/api.php
Route::get('/empresas/search', function (Request $request) {
    $query = $request->get('q');

    $empresas = App\Models\Empresa::where('nombre', 'like', "%{$query}%")
        ->orWhere('id', 'like', "%{$query}%")
        ->limit(10)
        ->get(['id', 'nombre']);

    return response()->json($empresas);
});

Route::get('/empresas/{id}', function ($id) {
    $empresa = App\Models\Empresa::find($id, ['id', 'nombre']);
    return response()->json($empresa);
});

Route::get('/productos/{id}/descripcion', [ProductoController::class, 'getDescripcion']);
Route::get('/productos/actualizados', [ProductoController::class, 'getProductosActualizados']);

