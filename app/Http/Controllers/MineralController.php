<?php

namespace App\Http\Controllers;

use App\Models\Mineral;
use App\Models\CategoriaMineral;
use Illuminate\Http\Request;

class MineralController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        
        $minerales = Mineral::with('categoria')
            ->when($search, function($query, $search) {
                return $query->where('nombre_mineral', 'LIKE', "%{$search}%");
            })
            ->orderBy('id_mineral')
            ->paginate(15);
        
        $minerales->appends(['search' => $search]);
        
        return view('minerales.index', compact('minerales', 'search'));
    }
    
    public function create()
    {
        $categorias = CategoriaMineral::all();
        return view('minerales.create', compact('categorias'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nombre_mineral' => 'required|string|max:50',
            'id_categoria_mineral' => 'required|exists:categorias_minerales,id_categoria_mineral',
            'pureza_quilates' => 'nullable|in:10,14,18,24',
            'precio_por_gramo_actual' => 'required|numeric|min:0',
            'stock_gramos' => 'required|numeric|min:0'
        ]);
        
        Mineral::create($request->all());
        
        return redirect()->route('minerales.index')->with('success', 'Mineral creado');
    }
    
    public function edit($id)
    {
        $mineral = Mineral::findOrFail($id);
        $categorias = CategoriaMineral::all();
        return view('minerales.edit', compact('mineral', 'categorias'));
    }
    
    public function update(Request $request, $id)
    {
        $mineral = Mineral::findOrFail($id);
        
        $request->validate([
            'precio_por_gramo_actual' => 'required|numeric|min:0',
            'stock_gramos' => 'required|numeric|min:0'
        ]);
        
        $mineral->update($request->all());
        
        return redirect()->route('minerales.index')->with('success', 'Mineral actualizado');
    }
    
    public function destroy($id)
    {
        try {
            $mineral = Mineral::findOrFail($id);
            
            if($mineral->aleaciones()->count() > 0) {
                return redirect()->route('minerales.index')->with('error', 'No se puede eliminar: El mineral esta siendo usado en pedidos');
            }
            
            $mineral->delete();
            
            return redirect()->route('minerales.index')->with('success', 'Mineral eliminado');
        } catch (\Exception $e) {
            return redirect()->route('minerales.index')->with('error', 'Error al eliminar mineral');
        }
    }
    
    public function apiList()
    {
        return response()->json(Mineral::where('activo', true)->get());
    }
}