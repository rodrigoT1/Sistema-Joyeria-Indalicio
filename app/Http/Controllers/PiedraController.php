<?php

namespace App\Http\Controllers;

use App\Models\PiedraPreciosa;
use App\Models\CategoriaPiedra;
use Illuminate\Http\Request;

class PiedraController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        
        $piedras = PiedraPreciosa::with('categoria')
            ->when($search, function($query, $search) {
                return $query->where('nombre_piedra', 'LIKE', "%{$search}%")
                    ->orWhere('color', 'LIKE', "%{$search}%");
            })
            ->orderBy('id_piedra', 'desc')
            ->paginate(15);
        
        $piedras->appends(['search' => $search]);
        
        return view('piedras.index', compact('piedras', 'search'));
    }
    
    public function create()
    {
        $categorias = CategoriaPiedra::all();
        return view('piedras.create', compact('categorias'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nombre_piedra' => 'required|string|max:50',
            'id_categoria_piedra' => 'required|exists:categorias_piedras,id_categoria_piedra',
            'precio_por_quilate_actual' => 'required|numeric|min:0',
            'talla' => 'nullable|string|max:30',
            'color' => 'nullable|string|max:20',
            'stock_unidades' => 'required|integer|min:0'
        ]);
        
        PiedraPreciosa::create($request->all());
        
        return redirect()->route('piedras.index')->with('success', 'Piedra creada');
    }
    
    public function edit($id)
    {
        $piedra = PiedraPreciosa::findOrFail($id);
        $categorias = CategoriaPiedra::all();
        return view('piedras.edit', compact('piedra', 'categorias'));
    }
    
    public function update(Request $request, $id)
    {
        $piedra = PiedraPreciosa::findOrFail($id);
        
        $request->validate([
            'nombre_piedra' => 'required|string|max:50',
            'precio_por_quilate_actual' => 'required|numeric|min:0',
            'stock_unidades' => 'required|integer|min:0'
        ]);
        
        $piedra->update($request->all());
        
        return redirect()->route('piedras.index')->with('success', 'Piedra actualizada');
    }
    
    public function destroy($id)
    {
        try {
            $piedra = PiedraPreciosa::findOrFail($id);
            
            if($piedra->detallesPedido()->count() > 0) {
                return redirect()->route('piedras.index')->with('error', 'No se puede eliminar: La piedra esta siendo usada en pedidos');
            }
            
            $piedra->delete();
            
            return redirect()->route('piedras.index')->with('success', 'Piedra eliminada');
        } catch (\Exception $e) {
            return redirect()->route('piedras.index')->with('error', 'Error al eliminar piedra');
        }
    }
}