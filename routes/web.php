<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\MineralController;
use App\Http\Controllers\PiedraController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\ProduccionController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\MLController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\AuditoriaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Autenticacion
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/', function () { 
    return redirect('/login'); 
});

// Rutas protegidas (requieren autenticacion)
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Perfil de usuario
    Route::get('/perfil', [AuthController::class, 'profile'])->name('profile');
    Route::put('/perfil', [AuthController::class, 'updateProfile'])->name('profile.update');
    
    // Configuracion del sistema
    Route::prefix('configuracion')->name('configuracion.')->group(function () {
        Route::get('/', [ConfiguracionController::class, 'index'])->name('index');
        Route::get('/exportar', [ConfiguracionController::class, 'exportarRespaldo'])->name('exportar');
    });
    
    // API para estadisticas
    Route::get('/api/configuracion/stats', [ConfiguracionController::class, 'getStats']);
    
    // Auditoria
    Route::get('/auditoria', [AuditoriaController::class, 'index'])->name('auditoria.index');
    Route::get('/api/auditoria', [AuditoriaController::class, 'getAuditoria']);
    
    // ==============================================
    // MODULO: CLIENTES
    // ==============================================
    Route::resource('clientes', ClienteController::class);
    
    // ==============================================
    // MODULO: MINERALES
    // ==============================================
    Route::resource('minerales', MineralController::class);
    
    // ==============================================
    // MODULO: PIEDRAS PRECIOSAS
    // ==============================================
    Route::resource('piedras', PiedraController::class);
    
    // ==============================================
    // MODULO: USUARIOS
    // ==============================================
    Route::resource('usuarios', UsuarioController::class);
    
    // ==============================================
    // MODULO: PEDIDOS
    // ==============================================
    Route::resource('pedidos', PedidoController::class);
    Route::put('/pedidos/{id}/estado', [PedidoController::class, 'updateEstado'])->name('pedidos.updateEstado');
    
    // ==============================================
    // MODULO: VENTAS
    // ==============================================
    Route::resource('ventas', VentaController::class);
    Route::get('/ventas/create', [VentaController::class, 'create'])->name('ventas.create');
    
    // ==============================================
    // MODULO: PRODUCCION
    // ==============================================
    Route::prefix('produccion')->name('produccion.')->group(function () {
        Route::get('/', [ProduccionController::class, 'index'])->name('index');
        Route::put('/{id}/estado', [ProduccionController::class, 'cambiarEstado'])->name('cambiarEstado');
        Route::post('/{id}/mano-obra', [ProduccionController::class, 'registrarManoObra'])->name('manoObra');
        Route::get('/{id}/historial', [ProduccionController::class, 'historial'])->name('historial');
        Route::get('/{id}/pesos-reales', [ProduccionController::class, 'formPesosReales'])->name('pesosReales');
        Route::post('/{id}/pesos-reales', [ProduccionController::class, 'registrarPesosReales'])->name('registrarPesos');
        Route::post('/{id}/aprender', [ProduccionController::class, 'aprender'])->name('produccion.aprender');
    });
    
    // ==============================================
    // MODULO: REPORTES
    // ==============================================
    Route::prefix('reportes')->name('reportes.')->group(function () {
        Route::get('/', [ReporteController::class, 'index'])->name('index');
        Route::get('/ventas', [ReporteController::class, 'ventas'])->name('ventas');
        Route::get('/rentabilidad', [ReporteController::class, 'rentabilidad'])->name('rentabilidad');
        Route::get('/clientes', [ReporteController::class, 'clientesFrecuentes'])->name('clientes');
        Route::get('/inventario', [ReporteController::class, 'inventario'])->name('inventario');
        Route::get('/pedidos-estado', [ReporteController::class, 'pedidosPorEstado'])->name('pedidos_estado');
        Route::get('/minerales-populares', [ReporteController::class, 'mineralesMasUsados'])->name('minerales_populares');
        Route::get('/exportar', [ReporteController::class, 'exportarExcel'])->name('exportar');
        Route::get('/exportar-pdf', [ReporteController::class, 'exportarPDF'])->name('exportarPDF');
    });
    
    // ==============================================
    // MODULO: MACHINE LEARNING (IA)
    // ==============================================
    Route::prefix('ml')->name('ml.')->group(function () {
        Route::post('/predict', [MLController::class, 'predict'])->name('predict');
        Route::get('/evaluate', [MLController::class, 'evaluate'])->name('evaluate');
        Route::get('/stats', [MLController::class, 'getStats'])->name('stats');
        Route::get('/status', [MLController::class, 'status'])->name('status');
        Route::post('/train', [MLController::class, 'train'])->name('train');
    });

    // ==============================================
    // RUTAS DE PRUEBA PARA ML
    // ==============================================
    Route::get('/test-ml', function () {
        try {
            $ml = new \App\Services\MLService();
            
            $testData = [
                'tipo_joya' => 'anillo',
                'porcentaje_oro' => 75,
                'porcentaje_plata' => 15,
                'porcentaje_cobre' => 10,
                'peso_gramos' => 10,
                'tipo_piedra' => 'Ninguna',
                'quilates_piedra' => 0,
                'precio_piedra_por_quilate_bs' => 0,
                'nivel_complejidad' => 2,
                'horas_mano_obra' => 5
            ];
            
            $resultado = $ml->predict($testData);
            
            return response()->json([
                'success' => true,
                'ml_available' => $ml->isAvailable(),
                'stats' => $ml->getStats(),
                'prediccion_prueba' => $resultado
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
        }
    });
});


Route::get('/api/clientes', [ClienteController::class, 'apiList']);
Route::get('/api/minerales', [MineralController::class, 'apiList']);
Route::get('/api/pedidos', [PedidoController::class, 'apiList']);
Route::get('/api/ventas', [VentaController::class, 'apiList']);