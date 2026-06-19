<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoriaMineral extends Model
{
    protected $table = 'categorias_minerales';
    protected $primaryKey = 'id_categoria_mineral';
    public $timestamps = true;
    
    protected $fillable = ['nombre_categoria', 'descripcion', 'activo'];
    
    protected $casts = ['activo' => 'boolean'];
    
    public function minerales()
    {
        return $this->hasMany(Mineral::class, 'id_categoria_mineral', 'id_categoria_mineral');
    }
}