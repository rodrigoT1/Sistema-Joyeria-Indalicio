<?php

namespace App\Http\Controllers;

use App\Models\AuditoriaCambio;
use Illuminate\Http\Request;

class AuditoriaController extends Controller
{
    public function index()
    {
        return view('auditoria.index');
    }
    
    public function getAuditoria(Request $request)
    {
        $auditoria = AuditoriaCambio::with('usuario')
            ->orderBy('fecha_cambio', 'desc')
            ->paginate(20);
        
        return response()->json($auditoria);
    }
}