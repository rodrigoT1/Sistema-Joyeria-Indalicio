<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Pedido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    public function index()
    {
        $ventas = Venta::with('pedido.cliente')
            ->orderBy('fecha_venta', 'desc')
            ->paginate(15);
        
        $totalVentas = Venta::sum('precio_venta_final');
        $ventasMes = Venta::whereMonth('fecha_venta', date('m'))
            ->whereYear('fecha_venta', date('Y'))
            ->sum('precio_venta_final');
        
        return view('ventas.index', compact('ventas', 'totalVentas', 'ventasMes'));
    }
    
    public function create()
    {
        $pedidos = Pedido::where('estado', 'entregado')
            ->whereDoesntHave('venta')
            ->get();
        
        return view('ventas.create', compact('pedidos'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'id_pedido' => 'required|exists:pedidos,id_pedido',
            'precio_venta_final' => 'required|numeric|min:0',
            'metodo_pago' => 'required|in:efectivo,transferencia,tarjeta,mixto'
        ]);
        
        $venta = Venta::create([
            'id_pedido' => $request->id_pedido,
            'id_usuario_venta' => auth()->id(),
            'fecha_venta' => now(),
            'precio_venta_final' => $request->precio_venta_final,
            'metodo_pago' => $request->metodo_pago,
            'comprobante' => $request->comprobante ?? 'FAC-' . $request->id_pedido
        ]);
        
        return redirect()->route('ventas.index')->with('success', 'Venta registrada exitosamente');
    }
    
    public function show($id)
    {
        $venta = Venta::with('pedido.cliente')->findOrFail($id);
        return view('ventas.show', compact('venta'));
    }
    
    public function apiList()
    {
        return response()->json(Venta::with('pedido.cliente')->orderBy('fecha_venta', 'desc')->get());
    }
}