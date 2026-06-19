<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManoObra extends Model
{
    protected $table = 'mano_obra';
    protected $primaryKey = 'id_mano_obra';
    public $timestamps = true;
    
    protected $fillable = [
        'id_pedido', 'horas_reales', 'costo_por_hora', 'observaciones'
    ];
    
    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'id_pedido', 'id_pedido');
    }
}