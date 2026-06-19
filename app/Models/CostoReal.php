<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CostoReal extends Model
{
    protected $table = 'costos_reales';
    protected $primaryKey = 'id_costo_real';
    public $timestamps = false;

    protected $fillable = [
        'id_pedido',
        'peso_total_real_gramos',
        'costo_real_materiales',
        'costo_real_piedras',
        'costo_real_mano_obra',
        'rentabilidad'
    ];

    protected $casts = [
        'peso_total_real_gramos' => 'decimal:2',
        'costo_real_materiales' => 'decimal:2',
        'costo_real_piedras' => 'decimal:2',
        'costo_real_mano_obra' => 'decimal:2',
        'rentabilidad' => 'decimal:2'
    ];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'id_pedido', 'id_pedido');
    }
}