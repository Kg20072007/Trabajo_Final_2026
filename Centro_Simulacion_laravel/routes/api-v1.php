<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\AIController;
use App\Http\Controllers\CronogramaController;
use App\Http\Controllers\AmbienteController;
use App\Http\Controllers\EquipoController;
use App\Http\Controllers\InsumoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\SimulacionController;
use App\Http\Controllers\UsserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SimulacionEquipoController;
use App\Http\Controllers\SimulacionInsumoController;
use App\Http\Controllers\AuthReservaController;
use App\Http\Controllers\PrestamoController;
use App\Http\Controllers\MovimientoInventarioController;

// ─── Rutas Públicas ───────────────────────────────────────────
Route::post('login', [UsserController::class, 'login']);
Route::post('register', [UsserController::class, 'store']);
Route::get('email/verify/{id}/{hash}', [UsserController::class, 'verifyEmail'])
    ->name('verification.verify');

Route::post('password/enviar-otp', [AuthReservaController::class, 'enviarOtpRecuperacion']);
Route::post('password/restablecer', [AuthReservaController::class, 'restablecerPassword']);

// ─── Ruta de Inteligencia Artificial (Pública y con prefijo v1) ───
Route::post('ai/consultar', [AIController::class, 'consultarSimulacion']);


// ─── Rutas Protegidas ──────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    Route::get('user/profile', function (Request $request) {
        return response()->json($request->user()->load('role'));
    });

    // CRUD de cronogramas
    Route::get('cronogramas', [CronogramaController::class, 'index']);
    Route::post('cronogramas', [CronogramaController::class, 'store']);
    Route::get('cronogramas/{id}', [CronogramaController::class, 'show']);
    Route::put('cronogramas/{id}', [CronogramaController::class, 'update']);
    Route::delete('cronogramas/{id}', [CronogramaController::class, 'destroy']);
    Route::post('cronogramas/{id}/aprobar', [CronogramaController::class, 'aprobar']);
    Route::post('cronogramas/{id}/cancelar', [CronogramaController::class, 'cancelar']);

    // CRUD de Ambientes
    Route::get('ambientes', [AmbienteController::class, 'index'])->name('api.v1.ambientes.index');
    Route::post('ambientes', [AmbienteController::class, 'store'])->name('api.v1.ambientes.store');
    Route::get('ambientes/{ambiente}', [AmbienteController::class, 'show'])->name('api.v1.ambientes.show');
    Route::put('ambientes/{ambiente}', [AmbienteController::class, 'update'])->name('api.v1.ambientes.update');
    Route::delete('ambientes/{ambiente}', [AmbienteController::class, 'destroy'])->name('api.v1.ambientes.destroy');

    // CRUD de Equipos
    Route::get('equipos', [EquipoController::class, 'index'])->name('api.v1.equipos.index');
    Route::post('equipos', [EquipoController::class, 'store'])->name('api.v1.equipos.store');
    Route::get('equipos/{equipo}', [EquipoController::class, 'show'])->name('api.v1.equipos.show');
    Route::put('equipos/{equipo}', [EquipoController::class, 'update'])->name('api.v1.equipos.update');
    Route::delete('equipos/{equipo}', [EquipoController::class, 'destroy'])->name('api.v1.equipos.destroy');

    // CRUD de Insumos
    Route::get('insumos', [InsumoController::class, 'index'])->name('api.v1.insumos.index');
    Route::post('insumos', [InsumoController::class, 'store'])->name('api.v1.insumos.store');
    Route::get('insumos/{insumo}', [InsumoController::class, 'show'])->name('api.v1.insumos.show');
    Route::put('insumos/{insumo}', [InsumoController::class, 'update'])->name('api.v1.insumos.update');
    Route::delete('insumos/{insumo}', [InsumoController::class, 'destroy'])->name('api.v1.insumos.destroy');

    // CRUD de Reportes
    Route::get('reportes', [ReporteController::class, 'index'])->name('api.v1.reportes.index');
    Route::post('reportes', [ReporteController::class, 'store'])->name('api.v1.reportes.store');
    Route::get('reportes/{reporte}', [ReporteController::class, 'show'])->name('api.v1.reportes.show');
    Route::put('reportes/{reporte}', [ReporteController::class, 'update'])->name('api.v1.reportes.update');
    Route::delete('reportes/{reporte}', [ReporteController::class, 'destroy'])->name('api.v1.reportes.destroy');

    // CRUD de Servicios
    Route::get('servicios', [ServicioController::class, 'index'])->name('api.v1.servicios.index');
    Route::post('servicios', [ServicioController::class, 'store'])->name('api.v1.servicios.store');
    Route::get('servicios/{servicio}', [ServicioController::class, 'show'])->name('api.v1.servicios.show');
    Route::put('servicios/{servicio}', [ServicioController::class, 'update'])->name('api.v1.servicios.update');
    Route::delete('servicios/{servicio}', [ServicioController::class, 'destroy'])->name('api.v1.servicios.destroy');

    // CRUD de Simulaciones
    Route::get('simulacions', [SimulacionController::class, 'index'])->name('api.v1.simulacions.index');
    Route::post('simulacions', [SimulacionController::class, 'store'])->name('api.v1.simulacions.store');
    Route::get('simulacions/{simulacion}', [SimulacionController::class, 'show'])->name('api.v1.simulacion.show');
    Route::put('simulacions/{simulacion}', [SimulacionController::class, 'update'])->name('api.v1.simulacion.update');
    Route::delete('simulacions/{simulacion}', [SimulacionController::class, 'destroy'])->name('api.v1.simulacion.destroy');

    // CRUD de Ussers (Usuarios)
    Route::get('ussers', [UsserController::class, 'index'])->name('api.v1.ussers.index');
    Route::get('ussers/{usser}', [UsserController::class, 'show'])->name('api.v1.ussers.show');
    Route::put('ussers/{usser}', [UsserController::class, 'update'])->name('api.v1.ussers.update');
    Route::delete('ussers/{usser}', [UsserController::class, 'destroy'])->name('api.v1.ussers.destroy');

    // CRUD de Roles
    Route::get('roles', [RoleController::class, 'index'])->name('api.v1.roles.index');
    Route::post('roles', [RoleController::class, 'store'])->name('api.v1.roles.store');
    Route::get('roles/{role}', [RoleController::class, 'show'])->name('api.v1.roles.show');
    Route::put('roles/{role}', [RoleController::class, 'update'])->name('api.v1.roles.update');
    Route::delete('roles/{role}', [RoleController::class, 'destroy'])->name('api.v1.roles.destroy');

    // CRUD de Simulacion Equipos
    Route::get('simulacion_equipos', [SimulacionEquipoController::class, 'index'])->name('api.v1.simulacion_equipos.index');
    Route::post('simulacion_equipos', [SimulacionEquipoController::class, 'store'])->name('api.v1.simulacion_equipos.store');
    Route::get('simulacion_equipos/{simulacion_equipo}', [SimulacionEquipoController::class, 'show'])->name('api.v1.simulacion_equipos.show');
    Route::put('simulacion_equipos/{simulacion_equipo}', [SimulacionEquipoController::class, 'update'])->name('api.v1.simulacion_equipos.update');
    Route::delete('simulacion_equipos/{simulacion_equipo}', [SimulacionEquipoController::class, 'destroy'])->name('api.v1.simulacion_equipos.destroy');

    // CRUD de Simulacion Insumos
    Route::get('simulacion_insumos', [SimulacionInsumoController::class, 'index'])->name('api.v1.simulacion_insumos.index');
    Route::post('simulacion_insumos', [SimulacionInsumoController::class, 'store'])->name('api.v1.simulacion_insumos.store');
    Route::get('simulacion_insumos/{simulacion_insumo}', [SimulacionInsumoController::class, 'show'])->name('api.v1.simulacion_insumos.show');
    Route::put('simulacion_insumos/{simulacion_insumo}', [SimulacionInsumoController::class, 'update'])->name('api.v1.simulacion_insumos.update');
    Route::delete('simulacion_insumos/{simulacion_insumo}', [SimulacionInsumoController::class, 'destroy'])->name('api.v1.simulacion_insumos.destroy');

    // CRUD de Préstamos de Equipos
    Route::get('prestamos', [PrestamoController::class, 'index'])->name('api.v1.prestamos.index');
    Route::post('prestamos', [PrestamoController::class, 'store'])->name('api.v1.prestamos.store');
    Route::get('prestamos/{prestamo}', [PrestamoController::class, 'show'])->name('api.v1.prestamos.show');
    Route::put('prestamos/{prestamo}', [PrestamoController::class, 'update'])->name('api.v1.prestamos.update');
    Route::delete('prestamos/{prestamo}', [PrestamoController::class, 'destroy'])->name('api.v1.prestamos.destroy');
    Route::post('prestamos/{prestamo}/aprobar', [PrestamoController::class, 'aprobar'])->name('api.v1.prestamos.aprobar');
    Route::post('prestamos/{prestamo}/cancelar', [PrestamoController::class, 'cancelar'])->name('api.v1.prestamos.cancelar');
    Route::post('prestamos/{prestamo}/equipos/{equipo}/devolver', [PrestamoController::class, 'devolverEquipo'])->name('api.v1.prestamos.devolver');

    // Movimientos de Inventario
    Route::get('movimientos_inventario', [MovimientoInventarioController::class, 'index'])->name('api.v1.movimientos.index');
    Route::post('movimientos_inventario', [MovimientoInventarioController::class, 'store'])->name('api.v1.movimientos.store');
    Route::get('movimientos_inventario/{movimiento}', [MovimientoInventarioController::class, 'show'])->name('api.v1.movimientos.show');
    Route::delete('movimientos_inventario/{movimiento}', [MovimientoInventarioController::class, 'destroy'])->name('api.v1.movimientos.destroy');

});