<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        
        $usuarios = User::with('rol')
            ->when($search, function($query, $search) {
                return $query->where('nombre_usuario', 'LIKE', "%{$search}%")
                    ->orWhere('nombres', 'LIKE', "%{$search}%")
                    ->orWhere('apellidos', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            })
            ->orderBy('id_usuario', 'desc')
            ->paginate(15);
        
        $usuarios->appends(['search' => $search]);
        
        return view('usuarios.index', compact('usuarios', 'search'));
    }
    
    public function create()
    {
        $roles = Rol::all();
        return view('usuarios.create', compact('roles'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nombre_usuario' => 'required|string|max:50|unique:usuarios,nombre_usuario',
            'nombres' => 'required|string|max:60',
            'apellidos' => 'required|string|max:60',
            'email' => 'nullable|email|max:100|unique:usuarios,email',
            'password' => 'required|string|min:6|confirmed',
            'id_rol' => 'required|exists:roles,id_rol'
        ], [
            'nombre_usuario.required' => 'El nombre de usuario es obligatorio',
            'nombre_usuario.unique' => 'Este nombre de usuario ya existe, elija otro',
            'nombres.required' => 'Los nombres son obligatorios',
            'apellidos.required' => 'Los apellidos son obligatorios',
            'email.unique' => 'Este email ya esta registrado',
            'password.required' => 'La contraseña es obligatoria',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres',
            'password.confirmed' => 'Las contraseñas no coinciden',
            'id_rol.required' => 'Debe seleccionar un rol'
        ]);
        
        User::create([
            'nombre_usuario' => $request->nombre_usuario,
            'contrasena_hash' => Hash::make($request->password),
            'nombres' => $request->nombres,
            'apellidos' => $request->apellidos,
            'email' => $request->email,
            'id_rol' => $request->id_rol,
            'activo' => true,
            'fecha_creacion' => now()
        ]);
        
        return redirect()->route('usuarios.index')->with('success', 'Usuario creado exitosamente');
    }
    
    public function edit($id)
    {
        $usuario = User::findOrFail($id);
        $roles = Rol::all();
        return view('usuarios.edit', compact('usuario', 'roles'));
    }
    
    public function update(Request $request, $id)
    {
        $usuario = User::findOrFail($id);
        
        $rules = [
            'nombres' => 'required|string|max:60',
            'apellidos' => 'required|string|max:60',
            'email' => [
                'nullable',
                'email',
                'max:100',
                Rule::unique('usuarios', 'email')->ignore($id, 'id_usuario')
            ],
            'id_rol' => 'required|exists:roles,id_rol',
            'activo' => 'sometimes|boolean'
        ];
        
        if ($request->filled('password')) {
            $rules['password'] = 'required|string|min:6|confirmed';
        }
        
        $request->validate($rules, [
            'nombres.required' => 'Los nombres son obligatorios',
            'apellidos.required' => 'Los apellidos son obligatorios',
            'email.unique' => 'Este email ya esta registrado',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres',
            'password.confirmed' => 'Las contraseñas no coinciden',
            'id_rol.required' => 'Debe seleccionar un rol'
        ]);
        
        $data = [
            'nombres' => $request->nombres,
            'apellidos' => $request->apellidos,
            'email' => $request->email,
            'id_rol' => $request->id_rol,
            'activo' => $request->has('activo')
        ];
        
        if ($request->filled('password')) {
            $data['contrasena_hash'] = Hash::make($request->password);
        }
        
        $usuario->update($data);
        
        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado exitosamente');
    }
    
    public function destroy($id)
    {
        try {
            $usuario = User::findOrFail($id);
            if ($usuario->id_usuario == Auth::id()) {
                if(request()->ajax()) {
                    return response()->json(['success' => false, 'message' => 'No puedes eliminarte a ti mismo']);
                }
                return redirect()->route('usuarios.index')->with('error', 'No puedes eliminarte a ti mismo');
            }
            $usuario->delete();
            
            if(request()->ajax()) {
                return response()->json(['success' => true, 'message' => 'Usuario eliminado']);
            }
            return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado');
        } catch (\Exception $e) {
            if(request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Error al eliminar usuario']);
            }
            return redirect()->route('usuarios.index')->with('error', 'Error al eliminar usuario');
        }
    }
}