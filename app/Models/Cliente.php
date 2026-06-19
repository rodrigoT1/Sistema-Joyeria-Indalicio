<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cliente extends Model
{
    use SoftDeletes;
    
    protected $table = 'clientes';
    protected $primaryKey = 'id_cliente';
    public $timestamps = true;
    
    const CREATED_AT = 'fecha_registro';
    const UPDATED_AT = null;
    
    protected $fillable = [
        'nombres', 
        'apellidos', 
        'telefono', 
        'telefono_alternativo',
        'direccion', 
        'email', 
        'activo'
    ];
    
    protected $casts = [
        'activo' => 'boolean',
        'fecha_registro' => 'datetime'
    ];
    
    protected $dates = ['deleted_at'];
    
    public function getNombreCompletoAttribute()
    {
        return $this->nombres . ' ' . $this->apellidos;
    }
    
    public function pedidos()
    {
        return $this->hasMany(Pedido::class, 'id_cliente', 'id_cliente');
    }
}