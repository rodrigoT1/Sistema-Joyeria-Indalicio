<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Cliente;
use App\Models\TipoJoya;
use App\Models\NivelComplejidad;
use App\Models\Mineral;
use App\Models\PiedraPreciosa;
use App\Models\HistorialEstado;
use App\Models\DetalleAleacion;
use App\Models\DetallePiedra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PedidoController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        
        $pedidos = Pedido::with(['cliente', 'tipoJoya', 'complejidad'])
            ->when($search, function($query, $search) {
                return $query->where('id_pedido', 'LIKE', "%{$search}%")
                    ->orWhereHas('cliente', function($q) use ($search) {
                        $q->where('nombres', 'LIKE', "%{$search}%")
                          ->orWhere('apellidos', 'LIKE', "%{$search}%");
                    });
            })
            ->orderBy('id_pedido', 'desc')
            ->paginate(15);
        
        $pedidos->appends(['search' => $search]);
        
        return view('pedidos.index', compact('pedidos', 'search'));
    }
    
    public function create()
    {
        $clientes = Cliente::where('activo', true)->get();
        $tiposJoyas = TipoJoya::where('activo', true)->get();
        $nivelesComplejidad = NivelComplejidad::all();
        $minerales = Mineral::where('activo', true)->get();
        $piedras = PiedraPreciosa::where('activo', true)->get();
        
        return view('pedidos.create', compact('clientes', 'tiposJoyas', 'nivelesComplejidad', 'minerales', 'piedras'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'id_cliente' => 'required|exists:clientes,id_cliente',
            'id_tipo_joya' => 'required|exists:tipos_joya,id_tipo_joya',
            'id_complejidad' => 'required|exists:niveles_complejidad,id_complejidad',
            'precio_final_aprobado' => 'nullable|numeric|min:0',
            'medidas' => 'nullable|string|max:100',
            'observaciones' => 'nullable|string',
            'fecha_entrega_prometida' => 'nullable|date',
            'peso_total_gramos' => 'required|numeric|min:0.1',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);
        
        $user = Auth::user();
        $pesoTotal = $request->peso_total_gramos;
        
        if ($request->has('aleaciones')) {
            foreach ($request->aleaciones as $aleacion) {
                if (!empty($aleacion['id_mineral']) && !empty($aleacion['porcentaje'])) {
                    $mineral = Mineral::find($aleacion['id_mineral']);
                    $gramosNecesarios = ($aleacion['porcentaje'] / 100) * $pesoTotal;
                    
                    if (!$mineral || !$mineral->hasStock($gramosNecesarios)) {
                        $stockActual = $mineral ? $mineral->stock_gramos : 0;
                        return back()->with('error', "No hay suficiente stock de {$mineral->nombre_mineral}. Disponible: {$stockActual}g, Necesitas: {$gramosNecesarios}g")->withInput();
                    }
                }
            }
        }
        
        $imagenPath = null;
        if ($request->hasFile('imagen')) {
            $imagen = $request->file('imagen');
            $nombreImagen = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $imagen->getClientOriginalName());
            $imagenPath = $imagen->storeAs('pedidos_imagenes', $nombreImagen, 'public');
        }
        
        $pedido = Pedido::create([
            'id_cliente' => $request->id_cliente,
            'id_tipo_joya' => $request->id_tipo_joya,
            'id_complejidad' => $request->id_complejidad,
            'id_usuario_registro' => $user->id_usuario,
            'medidas' => $request->medidas,
            'observaciones' => $request->observaciones,
            'fecha_entrega_prometida' => $request->fecha_entrega_prometida,
            'precio_final_aprobado' => $request->precio_final_aprobado,
            'estado' => 'cotizado',
            'fecha_cotizacion' => now(),
            'imagen' => $imagenPath
        ]);
        
        if ($request->has('aleaciones')) {
            foreach ($request->aleaciones as $aleacion) {
                if (!empty($aleacion['id_mineral']) && !empty($aleacion['porcentaje'])) {
                    $mineral = Mineral::find($aleacion['id_mineral']);
                    $gramosNecesarios = ($aleacion['porcentaje'] / 100) * $pesoTotal;
                    $mineral->descontarStock($gramosNecesarios);
                    
                    DetalleAleacion::create([
                        'id_pedido' => $pedido->id_pedido,
                        'id_mineral' => $aleacion['id_mineral'],
                        'porcentaje' => $aleacion['porcentaje']
                    ]);
                }
            }
        }
        
        if ($request->has('piedras')) {
            foreach ($request->piedras as $piedra) {
                if (!empty($piedra['id_piedra'])) {
                    $piedraData = PiedraPreciosa::find($piedra['id_piedra']);
                    if ($piedraData) {
                        $piedraData->stock_unidades -= 1;
                        $piedraData->save();
                        
                        DetallePiedra::create([
                            'id_pedido' => $pedido->id_pedido,
                            'id_piedra' => $piedra['id_piedra'],
                            'cantidad' => 1,
                            'peso_quilates' => $piedra['peso_quilates'] ?? 0,
                            'precio_estimado' => ($piedraData->precio_por_quilate_actual * ($piedra['peso_quilates'] ?? 0))
                        ]);
                    }
                }
            }
        }
        
        return redirect()->route('pedidos.index')->with('success', 'Pedido creado exitosamente. Stock actualizado.');
    }
    
    public function show($id)
    {
        $pedido = Pedido::with([
            'cliente', 
            'tipoJoya', 
            'complejidad', 
            'aleaciones.mineral', 
            'piedras.piedra', 
            'venta',
            'costoReal'
        ])->findOrFail($id);
        
        return view('pedidos.show', compact('pedido'));
    }
    
    public function edit($id)
    {
        $pedido = Pedido::findOrFail($id);
        $clientes = Cliente::where('activo', true)->get();
        $tiposJoyas = TipoJoya::where('activo', true)->get();
        $nivelesComplejidad = NivelComplejidad::all();
        
        return view('pedidos.edit', compact('pedido', 'clientes', 'tiposJoyas', 'nivelesComplejidad'));
    }
    
    public function update(Request $request, $id)
    {
        $pedido = Pedido::findOrFail($id);
        
        $request->validate([
            'id_cliente' => 'required|exists:clientes,id_cliente',
            'id_tipo_joya' => 'required|exists:tipos_joya,id_tipo_joya',
            'id_complejidad' => 'required|exists:niveles_complejidad,id_complejidad',
            'medidas' => 'nullable|string|max:100',
            'observaciones' => 'nullable|string',
            'precio_final_aprobado' => 'nullable|numeric|min:0',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);
        
        if ($request->hasFile('imagen')) {
            if ($pedido->imagen && Storage::disk('public')->exists($pedido->imagen)) {
                Storage::disk('public')->delete($pedido->imagen);
            }
            
            $imagen = $request->file('imagen');
            $nombreImagen = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $imagen->getClientOriginalName());
            $imagenPath = $imagen->storeAs('pedidos_imagenes', $nombreImagen, 'public');
            $pedido->imagen = $imagenPath;
        }
        
        $pedido->update($request->except('imagen'));
        
        return redirect()->route('pedidos.show', $pedido->id_pedido)->with('success', 'Pedido actualizado');
    }
    
    public function updateEstado(Request $request, $id)
    {
        try {
            $pedido = Pedido::findOrFail($id);
            $estadoAnterior = $pedido->estado;
            $nuevoEstado = $request->estado;
            
            $pedido->estado = $nuevoEstado;
            $pedido->save();
            
            DB::table('historial_estados')->insert([
                'id_pedido' => $id,
                'estado_anterior' => $estadoAnterior,
                'estado_nuevo' => $nuevoEstado,
                'id_usuario' => Auth::user()->id_usuario,
                'created_at' => now(),
                'updated_at' => null
            ]);
            
            return redirect()->back()->with('success', 'Estado actualizado a ' . $nuevoEstado);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al cambiar estado: ' . $e->getMessage());
        }
    }
    
    public function destroy($id)
    {
        try {
            $pedido = Pedido::findOrFail($id);
            
            if($pedido->venta) {
                return redirect()->route('pedidos.index')->with('error', 'No se puede eliminar: El pedido ya tiene una venta registrada');
            }
            
            if ($pedido->imagen && Storage::disk('public')->exists($pedido->imagen)) {
                Storage::disk('public')->delete($pedido->imagen);
            }
            
            $pedido->delete();
            
            return redirect()->route('pedidos.index')->with('success', 'Pedido eliminado');
        } catch (\Exception $e) {
            return redirect()->route('pedidos.index')->with('error', 'Error al eliminar pedido');
        }
    }
    
    public function apiList()
    {
        return response()->json(Pedido::with('cliente')->orderBy('id_pedido', 'desc')->get());
    }
}