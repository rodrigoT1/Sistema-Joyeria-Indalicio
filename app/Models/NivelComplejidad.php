<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NivelComplejidad extends Model
{
    protected $table = 'niveles_complejidad';
    protected $primaryKey = 'id_complejidad';
    public $timestamps = true;
    
    protected $fillable = ['nombre_complejidad', 'factor_incremento', 'horas_base_estimadas'];
    
    protected $casts = [
        'factor_incremento' => 'decimal:2',
        'horas_base_estimadas' => 'decimal:2'
    ];
    
    public function pedidos()
    {
        return $this->hasMany(Pedido::class, 'id_complejidad', 'id_complejidad');
    }
}