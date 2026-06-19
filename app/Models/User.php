<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'usuarios';
    protected $primaryKey = 'id_usuario';
    public $timestamps = false;

    protected $fillable = [
        'nombre_usuario',
        'contrasena_hash',
        'nombres',
        'apellidos',
        'email',
        'id_rol',
        'activo',
        'ultimo_acceso',
        'fecha_creacion'
    ];

    protected $hidden = [
        'contrasena_hash',
        'remember_token',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    // IMPORTANTE: Esto le dice a Laravel que use 'nombre_usuario' para login
    public function getAuthIdentifierName()
    {
        return 'nombre_usuario';
    }

    public function getAuthPassword()
    {
        return $this->contrasena_hash;
    }

    public function getRememberToken()
    {
        return $this->remember_token;
    }

    public function setRememberToken($value)
    {
        $this->remember_token = $value;
    }

    public function getRememberTokenName()
    {
        return 'remember_token';
    }

    public function rol()
    {
        return $this->belongsTo(Rol::class, 'id_rol', 'id_rol');
    }

    public function getNombreCompletoAttribute()
    {
        return $this->nombres . ' ' . $this->apellidos;
    }

    public function isAdmin()
    {
        return $this->id_rol == 3;
    }

    public function isMaestroJoyero()
    {
        return $this->id_rol == 1;
    }

    public function isVendedor()
    {
        return $this->id_rol == 2;
    }
}