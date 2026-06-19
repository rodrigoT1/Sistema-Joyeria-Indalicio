<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';
    public $timestamps = true;
    
    protected $fillable = [
        'nombre_usuario', 
        'contrasena_hash', 
        'nombres', 
        'apellidos',
        'email', 
        'id_rol', 
        'activo', 
        'ultimo_acceso'
    ];
    
    protected $hidden = ['contrasena_hash'];
    
    protected $casts = [
        'activo' => 'boolean',
        'ultimo_acceso' => 'datetime'
    ];
    
    public function rol()
    {
        return $this->belongsTo(Rol::class, 'id_rol', 'id_rol');
    }
    
    public function getNombreCompletoAttribute()
    {
        return $this->nombres . ' ' . $this->apellidos;
    }
    
    public function pedidosRegistrados()
    {
        return $this->hasMany(Pedido::class, 'id_usuario_registro', 'id_usuario');
    }
    
    public function ventasRealizadas()
    {
        return $this->hasMany(Venta::class, 'id_usuario_venta', 'id_usuario');
    }
}