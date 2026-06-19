<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetallePiedra extends Model
{
    protected $table = 'detalle_piedras';
    protected $primaryKey = 'id_detalle_piedra';
    public $timestamps = false;
    
    protected $fillable = ['id_pedido', 'id_piedra', 'cantidad', 'peso_quilates', 'precio_estimado'];
    
    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'id_pedido', 'id_pedido');
    }
    
    public function piedra()
    {
        return $this->belongsTo(PiedraPreciosa::class, 'id_piedra', 'id_piedra');
    }
}