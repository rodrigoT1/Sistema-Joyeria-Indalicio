<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $table = 'pedidos';
    protected $primaryKey = 'id_pedido';
    public $timestamps = true;
    
    const CREATED_AT = 'fecha_cotizacion';
    const UPDATED_AT = 'updated_at';
    
    protected $fillable = [
        'id_cliente', 
        'id_tipo_joya', 
        'id_complejidad', 
        'id_usuario_registro',
        'fecha_cotizacion', 
        'fecha_entrega_prometida', 
        'medidas', 
        'observaciones',
        'imagen',
        'estado', 
        'precio_estimado_ml', 
        'precio_corregido_manual', 
        'precio_final_aprobado'
    ];
    
    protected $casts = [
        'fecha_cotizacion' => 'datetime',
        'fecha_entrega_prometida' => 'date',
        'precio_estimado_ml' => 'decimal:2',
        'precio_corregido_manual' => 'decimal:2',
        'precio_final_aprobado' => 'decimal:2'
    ];
    
    const ESTADOS = [
        'cotizado' => 'Cotizado',
        'aprobado' => 'Aprobado',
        'en_produccion' => 'En Produccion',
        'terminado' => 'Terminado',
        'entregado' => 'Entregado',
        'cancelado' => 'Cancelado'
    ];
    
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'id_cliente', 'id_cliente');
    }
    
    public function tipoJoya()
    {
        return $this->belongsTo(TipoJoya::class, 'id_tipo_joya', 'id_tipo_joya');
    }
    
    public function complejidad()
    {
        return $this->belongsTo(NivelComplejidad::class, 'id_complejidad', 'id_complejidad');
    }
    
    public function aleaciones()
    {
        return $this->hasMany(DetalleAleacion::class, 'id_pedido', 'id_pedido');
    }
    
    public function piedras()
    {
        return $this->hasMany(DetallePiedra::class, 'id_pedido', 'id_pedido');
    }
    
    public function venta()
    {
        return $this->hasOne(Venta::class, 'id_pedido', 'id_pedido');
    }
    
    public function costoReal()
    {
        return $this->hasOne(CostoReal::class, 'id_pedido', 'id_pedido');
    }
    
    public function historialEstados()
    {
        return $this->hasMany(HistorialEstado::class, 'id_pedido', 'id_pedido');
    }
    
    public function getImagenUrlAttribute()
    {
        if ($this->imagen) {
            return asset('storage/' . $this->imagen);
        }
        return null;
    }
    
    public function getPrecioFinalAttribute()
    {
        if ($this->precio_final_aprobado) {
            return $this->precio_final_aprobado;
        }
        if ($this->precio_corregido_manual) {
            return $this->precio_corregido_manual;
        }
        return $this->precio_estimado_ml ?? 0;
    }
    
    public function getEstadoNombreAttribute()
    {
        return self::ESTADOS[$this->estado] ?? $this->estado;
    }
}