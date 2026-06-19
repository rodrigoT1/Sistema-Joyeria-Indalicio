<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DatabaseTestController extends Controller
{
    public function testConnection()
    {
        // Variable para almacenar el resultado
        $resultado = [];
        
        try {
            // 1. Probar conexión a la base de datos
            $dbName = DB::connection()->getDatabaseName();
            
            $resultado['conexion'] = [
                'estado' => '✅ EXITOSA',
                'base_datos' => $dbName,
                'host' => config('database.connections.mysql.host'),
                'puerto' => config('database.connections.mysql.port')
            ];
            
            // 2. Verificar tablas existentes
            $tablas = DB::select('SHOW TABLES');
            $listaTablas = array_map(function($tabla) {
                return reset($tabla);
            }, $tablas);
            
            $resultado['tablas'] = [
                'total' => count($listaTablas),
                'lista' => $listaTablas
            ];
            
            // 3. Contar registros en tablas importantes
            if (in_array('roles', $listaTablas)) {
                $resultado['roles_count'] = DB::table('roles')->count();
            }
            
            if (in_array('usuarios', $listaTablas)) {
                $resultado['usuarios_count'] = DB::table('usuarios')->count();
            }
            
            if (in_array('clientes', $listaTablas)) {
                $resultado['clientes_count'] = DB::table('clientes')->count();
            }
            
            $resultado['mensaje'] = '🎉 Conexión exitosa a la base de datos Joyeria_Indalicio';
            $resultado['success'] = true;
            
        } catch (\Exception $e) {
            $resultado['conexion'] = [
                'estado' => '❌ FALLIDA',
                'error' => $e->getMessage()
            ];
            $resultado['mensaje'] = '⚠️ Error de conexión a la base de datos';
            $resultado['success'] = false;
        }
        
        // Retornar vista con los resultados
        return view('database-test', $resultado);
    }
}