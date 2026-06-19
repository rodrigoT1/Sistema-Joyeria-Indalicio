<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoriaPiedra extends Model
{
    protected $table = 'categorias_piedras';
    protected $primaryKey = 'id_categoria_piedra';
    public $timestamps = true;
    
    protected $fillable = ['nombre_categoria', 'descripcion', 'activo'];
    
    protected $casts = ['activo' => 'boolean'];
    
    public function piedras()
    {
        return $this->hasMany(PiedraPreciosa::class, 'id_categoria_piedra', 'id_categoria_piedra');
    }
}