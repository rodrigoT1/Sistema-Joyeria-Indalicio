<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditoriaCambio extends Model
{
    protected $table = 'auditoria_cambios';
    protected $primaryKey = 'id_auditoria';
    public $timestamps = false;
    
    protected $fillable = [
        'tabla_afectada',
        'id_registro_afectado',
        'campo_modificado',
        'valor_anterior',
        'valor_nuevo',
        'id_usuario',
        'fecha_cambio'
    ];
    
    protected $casts = [
        'fecha_cambio' => 'datetime'
    ];
    
    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id_usuario');
    }
}