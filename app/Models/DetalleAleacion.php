<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleAleacion extends Model
{
    protected $table = 'detalle_aleaciones';
    protected $primaryKey = 'id_detalle_aleacion';
    public $timestamps = false;
    
    protected $fillable = ['id_pedido', 'id_mineral', 'porcentaje'];
    
    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'id_pedido', 'id_pedido');
    }
    
    public function mineral()
    {
        return $this->belongsTo(Mineral::class, 'id_mineral', 'id_mineral');
    }
}