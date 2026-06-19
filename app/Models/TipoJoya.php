<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoJoya extends Model
{
    protected $table = 'tipos_joya';
    protected $primaryKey = 'id_tipo_joya';
    public $timestamps = true;
    
    protected $fillable = ['nombre_tipo', 'descripcion', 'activo'];
    
    protected $casts = ['activo' => 'boolean'];
    
    public function pedidos()
    {
        return $this->hasMany(Pedido::class, 'id_tipo_joya', 'id_tipo_joya');
    }
    
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }
}