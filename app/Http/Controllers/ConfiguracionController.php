<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Models\Pedido;
use App\Models\Cliente;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConfiguracionController extends Controller
{
    public function index()
    {
        return view('configuracion.index');
    }
    
    public function exportarRespaldo()
    {
        $tablas = ['clientes', 'minerales', 'piedras_preciosas', 'pedidos', 'ventas', 'usuarios'];
        
        if (!is_dir(storage_path('app/backups'))) {
            mkdir(storage_path('app/backups'), 0777, true);
        }
        
        $filename = storage_path('app/backups/respaldo_' . date('Y-m-d_H-i-s') . '.csv');
        $file = fopen($filename, 'w');
        
        fputcsv($file, ['Tabla', 'Datos']);
        
        foreach ($tablas as $tabla) {
            $data = DB::table($tabla)->get();
            fputcsv($file, [$tabla, '']);
            foreach ($data as $row) {
                fputcsv($file, (array)$row);
            }
            fputcsv($file, ['', '']);
        }
        
        fclose($file);
        
        return response()->download($filename)->deleteFileAfterSend(true);
    }
    
    public function getStats()
    {
        return response()->json([
            'totalClientes' => Cliente::count(),
            'totalPedidos' => Pedido::count(),
            'totalVentas' => Venta::count(),
            'totalUsuarios' => User::count()
        ]);
    }
}