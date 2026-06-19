<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClienteController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        
        $clientes = Cliente::where('activo', true)
            ->when($search, function($query, $search) {
                return $query->where('nombres', 'LIKE', "%{$search}%")
                    ->orWhere('apellidos', 'LIKE', "%{$search}%")
                    ->orWhere('telefono', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            })
            ->orderBy('id_cliente', 'desc')
            ->paginate(15);
        
        $clientes->appends(['search' => $search]);
        
        return view('clientes.index', compact('clientes', 'search'));
    }
    
    public function create()
    {
        return view('clientes.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nombres' => 'required|string|max:60',
            'apellidos' => 'required|string|max:60',
            'telefono' => 'required|string|max:20',
            'telefono_alternativo' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:200',
            'email' => 'nullable|email|max:100'
        ]);
        
        Cliente::create($request->all());
        
        return redirect()->route('clientes.index')->with('success', 'Cliente creado exitosamente');
    }
    
    public function edit($id)
    {
        $cliente = Cliente::findOrFail($id);
        return view('clientes.edit', compact('cliente'));
    }
    
    public function update(Request $request, $id)
    {
        $cliente = Cliente::findOrFail($id);
        
        $request->validate([
            'nombres' => 'required|string|max:60',
            'apellidos' => 'required|string|max:60',
            'telefono' => 'required|string|max:20',
            'telefono_alternativo' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:200',
            'email' => 'nullable|email|max:100'
        ]);
        
        $cliente->update($request->all());
        
        return redirect()->route('clientes.index')->with('success', 'Cliente actualizado');
    }
    
    public function destroy($id)
    {
        try {
            $cliente = Cliente::findOrFail($id);
            
            if($cliente->pedidos()->count() > 0) {
                return redirect()->route('clientes.index')->with('error', 'No se puede eliminar: El cliente tiene pedidos asociados');
            }
            
            $cliente->delete();
            
            return redirect()->route('clientes.index')->with('success', 'Cliente eliminado');
        } catch (\Exception $e) {
            return redirect()->route('clientes.index')->with('error', 'Error al eliminar cliente');
        }
    }
    
    public function apiList()
    {
        return response()->json(Cliente::orderBy('id_cliente', 'desc')->get());
    }
}