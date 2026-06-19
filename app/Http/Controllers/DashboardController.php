<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Pedido;
use App\Models\Venta;
use App\Models\Mineral;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Estadísticas generales
        $totalClientes = Cliente::count();
        $totalPedidos = Pedido::count();
        $totalVentas = Venta::count();
        
        // Ventas del mes actual
        $ventasMes = Venta::whereMonth('fecha_venta', date('m'))
            ->whereYear('fecha_venta', date('Y'))
            ->sum('precio_venta_final');
        
        // Ingreso total
        $ingresoTotal = Venta::sum('precio_venta_final');
        
        // Pedidos por estado
        $pedidosPorEstado = Pedido::select('estado', DB::raw('count(*) as total'))
            ->groupBy('estado')
            ->get();
        
        // Últimos 5 pedidos
        $ultimosPedidos = Pedido::with('cliente')
            ->orderBy('fecha_cotizacion', 'desc')
            ->limit(5)
            ->get();
        
        // Top 5 clientes
        $topClientes = Cliente::withCount('pedidos')
            ->withSum('pedidos', 'precio_final_aprobado')
            ->having('pedidos_count', '>', 0)
            ->orderBy('pedidos_count', 'desc')
            ->limit(5)
            ->get();
        
        // Minerales con bajo stock
        $mineralesBajoStock = Mineral::where('stock_gramos', '<', 50)
            ->where('activo', true)
            ->get();
        
        // Ventas por mes (últimos 6 meses)
        $ventasPorMes = Venta::select(
                DB::raw('DATE_FORMAT(fecha_venta, "%Y-%m") as mes'),
                DB::raw('SUM(precio_venta_final) as total')
            )
            ->whereDate('fecha_venta', '>=', DB::raw('DATE_SUB(NOW(), INTERVAL 6 MONTH)'))
            ->groupBy(DB::raw('DATE_FORMAT(fecha_venta, "%Y-%m")'))
            ->orderBy('mes', 'asc')
            ->get();
        
        return view('dashboard', compact(
            'totalClientes', 'totalPedidos', 'totalVentas', 'ventasMes',
            'ingresoTotal', 'pedidosPorEstado', 'ultimosPedidos',
            'topClientes', 'mineralesBajoStock', 'ventasPorMes'
        ));
    }
}