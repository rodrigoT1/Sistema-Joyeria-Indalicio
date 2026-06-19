<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PiedraPreciosa extends Model
{
    use SoftDeletes;
    
    protected $table = 'piedras_preciosas';
    protected $primaryKey = 'id_piedra';
    public $timestamps = true;
    
    protected $fillable = [
        'nombre_piedra', 'id_categoria_piedra', 'precio_por_quilate_actual',
        'talla', 'color', 'claridad', 'stock_unidades', 'activo'
    ];
    
    protected $dates = ['deleted_at'];
    
    public function categoria()
    {
        return $this->belongsTo(CategoriaPiedra::class, 'id_categoria_piedra');
    }
    
    public function detallesPedido()
    {
        return $this->hasMany(DetallePiedra::class, 'id_piedra', 'id_piedra');
    }
}