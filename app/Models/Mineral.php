<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mineral extends Model
{
    use SoftDeletes;
    
    protected $table = 'minerales';
    protected $primaryKey = 'id_mineral';
    public $timestamps = true;
    
    protected $fillable = [
        'nombre_mineral', 
        'id_categoria_mineral', 
        'pureza_quilates',
        'precio_por_gramo_actual', 
        'stock_gramos',
        'stock_minimo',
        'activo'
    ];
    
    protected $casts = [
        'precio_por_gramo_actual' => 'decimal:2',
        'stock_gramos' => 'decimal:2',
        'stock_minimo' => 'decimal:2',
        'activo' => 'boolean'
    ];
    
    protected $dates = ['deleted_at'];
    
    public function categoria()
    {
        return $this->belongsTo(CategoriaMineral::class, 'id_categoria_mineral');
    }
    
    public function getPrecioFormateadoAttribute()
    {
        return 'Bs ' . number_format($this->precio_por_gramo_actual, 2);
    }
    
    public function getStockFormateadoAttribute()
    {
        return number_format($this->stock_gramos, 2) . ' g';
    }
    
    public function getEstadoStockAttribute()
    {
        if ($this->stock_gramos <= 0) {
            return ['clase' => 'danger', 'texto' => 'Agotado'];
        }
        if ($this->stock_gramos <= $this->stock_minimo) {
            return ['clase' => 'warning', 'texto' => 'Stock Bajo'];
        }
        return ['clase' => 'success', 'texto' => 'En stock'];
    }
    
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }
    
    public function scopeBajoStock($query)
    {
        return $query->whereRaw('stock_gramos <= stock_minimo')->where('activo', true);
    }
    
    public function aleaciones()
    {
        return $this->hasMany(DetalleAleacion::class, 'id_mineral', 'id_mineral');
    }
    
    public function hasStock($cantidadGramos)
    {
        return $this->stock_gramos >= $cantidadGramos;
    }
    
    public function descontarStock($cantidadGramos)
    {
        if ($this->hasStock($cantidadGramos)) {
            $this->stock_gramos -= $cantidadGramos;
            $this->save();
            return true;
        }
        return false;
    }
}