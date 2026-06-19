<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\CostoReal;
use App\Models\Cliente;
use App\Models\Mineral;
use App\Models\Pedido;
use App\Models\DetalleAleacion;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function index()
    {
        return view('reportes.index');
    }

    public function ventas(Request $request)
    {
        $fechaInicio = $request->get('fecha_inicio') ? Carbon::parse($request->fecha_inicio) : Carbon::now()->startOfMonth();
        $fechaFin = $request->get('fecha_fin') ? Carbon::parse($request->fecha_fin) : Carbon::now()->endOfDay();

        $ventas = Venta::with('pedido.cliente')
            ->whereBetween('fecha_venta', [$fechaInicio, $fechaFin])
            ->orderBy('fecha_venta', 'desc')
            ->get();

        $totalVentas = $ventas->sum('precio_venta_final');
        $totalVentasEfectivo = $ventas->where('metodo_pago', 'efectivo')->sum('precio_venta_final');
        $totalVentasTransferencia = $ventas->where('metodo_pago', 'transferencia')->sum('precio_venta_final');
        $totalVentasTarjeta = $ventas->where('metodo_pago', 'tarjeta')->sum('precio_venta_final');
        $totalVentasMixto = $ventas->where('metodo_pago', 'mixto')->sum('precio_venta_final');

        return view('reportes.ventas', compact(
            'ventas', 'totalVentas',
            'totalVentasEfectivo', 'totalVentasTransferencia', 
            'totalVentasTarjeta', 'totalVentasMixto',
            'fechaInicio', 'fechaFin'
        ));
    }

    public function rentabilidad(Request $request)
    {
        $fechaInicio = $request->get('fecha_inicio') ? Carbon::parse($request->fecha_inicio) : Carbon::now()->startOfMonth();
        $fechaFin = $request->get('fecha_fin') ? Carbon::parse($request->fecha_fin) : Carbon::now()->endOfDay();

        $rentabilidad = CostoReal::with('pedido.cliente')
            ->whereHas('pedido', function($q) use ($fechaInicio, $fechaFin) {
                $q->whereBetween('fecha_cotizacion', [$fechaInicio, $fechaFin]);
            })
            ->orderBy('rentabilidad', 'desc')
            ->get();

        $totalRentabilidad = $rentabilidad->sum('rentabilidad');
        $promedioRentabilidad = $rentabilidad->avg('rentabilidad');
        $pedidosGanancia = $rentabilidad->where('rentabilidad', '>', 0)->count();
        $pedidosPerdida = $rentabilidad->where('rentabilidad', '<', 0)->count();
        $totalIngresos = $rentabilidad->sum(function($item) {
            return $item->pedido->precio_final_aprobado ?? 0;
        });
        $totalCostos = $rentabilidad->sum('costo_total_real');

        return view('reportes.rentabilidad', compact(
            'rentabilidad', 'totalRentabilidad',
            'promedioRentabilidad', 'pedidosGanancia', 'pedidosPerdida',
            'totalIngresos', 'totalCostos', 'fechaInicio', 'fechaFin'
        ));
    }

    public function clientesFrecuentes()
    {
        $topClientes = Cliente::withCount('pedidos')
            ->withSum('pedidos', 'precio_final_aprobado')
            ->whereHas('pedidos', function($q) {
                $q->whereNotNull('precio_final_aprobado');
            })
            ->orderBy('pedidos_count', 'desc')
            ->limit(10)
            ->get();

        $totalClientes = Cliente::count();
        $totalPedidos = Pedido::count();
        $promedioGasto = $topClientes->avg('pedidos_sum_precio_final_aprobado') ?? 0;

        return view('reportes.clientes', compact('topClientes', 'totalClientes', 'totalPedidos', 'promedioGasto'));
    }

    public function inventario()
    {
        $minerales = Mineral::with('categoria')->get();
        $stockTotal = $minerales->sum('stock_gramos');
        $mineralesBajoStock = $minerales->where('stock_gramos', '<', 50);
        $valorInventario = $minerales->sum(function($mineral) {
            return $mineral->stock_gramos * $mineral->precio_por_gramo_actual;
        });

        $piedras = \App\Models\PiedraPreciosa::with('categoria')->get();
        $stockPiedrasTotal = $piedras->sum('stock_unidades');
        $valorInventarioPiedras = $piedras->sum(function($piedra) {
            return $piedra->stock_unidades * ($piedra->precio_por_quilate_actual * 0.2);
        });

        return view('reportes.inventario', compact(
            'minerales', 'stockTotal', 'mineralesBajoStock',
            'valorInventario', 'piedras', 'stockPiedrasTotal', 'valorInventarioPiedras'
        ));
    }

    public function exportarExcel(Request $request)
    {
        $tipo = $request->get('tipo');
        $fechaInicio = $request->get('fecha_inicio', Carbon::now()->startOfMonth());
        $fechaFin = $request->get('fecha_fin', Carbon::now());
        
        if ($tipo == 'ventas') {
            $ventas = Venta::with('pedido.cliente')
                ->whereBetween('fecha_venta', [$fechaInicio, $fechaFin])
                ->get();
            
            $csvContent = "ID Venta,ID Pedido,Cliente,Monto,Metodo Pago,Fecha\n";
            foreach ($ventas as $venta) {
                $csvContent .= sprintf(
                    "%s,%s,%s,%s,%s,%s\n",
                    $venta->id_venta,
                    $venta->id_pedido,
                    $venta->pedido->cliente->nombre_completo ?? 'N/A',
                    number_format($venta->precio_venta_final, 2),
                    $venta->metodo_pago,
                    $venta->fecha_venta->format('d/m/Y H:i')
                );
            }
            
            return response($csvContent)
                ->header('Content-Type', 'text/csv; charset=UTF-8')
                ->header('Content-Disposition', 'attachment; filename="ventas_' . date('Y-m-d') . '.csv"');
        }
        
        if ($tipo == 'rentabilidad') {
            $rentabilidad = CostoReal::with('pedido.cliente')
                ->whereBetween('fecha_registro', [$fechaInicio, $fechaFin])
                ->get();
            
            $csvContent = "ID Pedido,Cliente,Costo Materiales,Costo Piedras,Costo Mano Obra,Costo Total,Precio Venta,Rentabilidad\n";
            foreach ($rentabilidad as $item) {
                $precioVenta = $item->pedido->precio_final_aprobado ?? 0;
                $csvContent .= sprintf(
                    "%s,%s,%s,%s,%s,%s,%s,%s\n",
                    $item->id_pedido,
                    $item->pedido->cliente->nombre_completo ?? 'N/A',
                    number_format($item->costo_real_materiales, 2),
                    number_format($item->costo_real_piedras, 2),
                    number_format($item->costo_real_mano_obra, 2),
                    number_format($item->costo_total_real, 2),
                    number_format($precioVenta, 2),
                    number_format($item->rentabilidad, 2)
                );
            }
            
            return response($csvContent)
                ->header('Content-Type', 'text/csv; charset=UTF-8')
                ->header('Content-Disposition', 'attachment; filename="rentabilidad_' . date('Y-m-d') . '.csv"');
        }
        
        if ($tipo == 'inventario') {
            $minerales = Mineral::all();
            
            $csvContent = "ID,Mineral,Categoria,Pureza,Precio/g,Stock(g),Valor Total\n";
            foreach ($minerales as $mineral) {
                $csvContent .= sprintf(
                    "%s,%s,%s,%s,%s,%s,%s\n",
                    $mineral->id_mineral,
                    $mineral->nombre_mineral,
                    $mineral->categoria->nombre_categoria ?? 'N/A',
                    $mineral->pureza_quilates ? $mineral->pureza_quilates . 'k' : '-',
                    number_format($mineral->precio_por_gramo_actual, 2),
                    number_format($mineral->stock_gramos, 2),
                    number_format($mineral->stock_gramos * $mineral->precio_por_gramo_actual, 2)
                );
            }
            
            return response($csvContent)
                ->header('Content-Type', 'text/csv; charset=UTF-8')
                ->header('Content-Disposition', 'attachment; filename="inventario_' . date('Y-m-d') . '.csv"');
        }
        
        return redirect()->back()->with('error', 'Tipo de reporte no valido');
    }

    public function exportarPDF(Request $request)
    {
        $tipo = $request->get('tipo');
        $fechaInicio = $request->get('fecha_inicio') 
            ? Carbon::parse($request->get('fecha_inicio')) 
            : Carbon::now()->startOfMonth();
        $fechaFin = $request->get('fecha_fin') 
            ? Carbon::parse($request->get('fecha_fin')) 
            : Carbon::now();

        if ($tipo == 'ventas') {
            $ventas = Venta::with('pedido.cliente')
                ->whereBetween('fecha_venta', [$fechaInicio, $fechaFin])
                ->orderBy('fecha_venta', 'desc')
                ->get();

            $totalVentas = $ventas->sum('precio_venta_final');

            $pdf = Pdf::loadView('reportes.pdf_ventas', compact(
                'ventas', 'totalVentas', 'fechaInicio', 'fechaFin'
            ));
            return $pdf->download('reporte_ventas_' . date('Y-m-d') . '.pdf');
        }

        if ($tipo == 'rentabilidad') {
            $rentabilidad = CostoReal::with('pedido.cliente')
                ->whereBetween('fecha_registro', [$fechaInicio, $fechaFin])
                ->get();

            $totalRentabilidad = $rentabilidad->sum('rentabilidad');
            $totalIngresos = $rentabilidad->sum(function($item) {
                return $item->pedido->precio_final_aprobado ?? 0;
            });
            $totalCostos = $rentabilidad->sum('costo_total_real');

            $pdf = Pdf::loadView('reportes.pdf_rentabilidad', compact(
                'rentabilidad', 'totalRentabilidad', 'totalIngresos', 'totalCostos',
                'fechaInicio', 'fechaFin'
            ));
            return $pdf->download('reporte_rentabilidad_' . date('Y-m-d') . '.pdf');
        }

        return redirect()->back()->with('error', 'Tipo de reporte no valido');
    }

    public function pedidosPorEstado()
    {
        $estados = [
            'cotizado' => Pedido::where('estado', 'cotizado')->count(),
            'aprobado' => Pedido::where('estado', 'aprobado')->count(),
            'en_produccion' => Pedido::where('estado', 'en_produccion')->count(),
            'terminado' => Pedido::where('estado', 'terminado')->count(),
            'entregado' => Pedido::where('estado', 'entregado')->count(),
            'cancelado' => Pedido::where('estado', 'cancelado')->count(),
        ];

        $totalPedidos = array_sum($estados);

        return view('reportes.pedidos_estado', compact('estados', 'totalPedidos'));
    }

    public function mineralesMasUsados()
    {
        $mineralesUsados = DetalleAleacion::select('id_mineral', DB::raw('SUM(porcentaje) as total_porcentaje'), DB::raw('COUNT(*) as cantidad_usos'))
            ->with('mineral')
            ->groupBy('id_mineral')
            ->orderBy('cantidad_usos', 'desc')
            ->limit(10)
            ->get();

        return view('reportes.minerales_populares', compact('mineralesUsados'));
    }
}