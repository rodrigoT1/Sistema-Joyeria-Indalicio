<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = 'ventas';
    protected $primaryKey = 'id_venta';
    public $timestamps = true;
    
    protected $fillable = [
        'id_pedido', 
        'id_usuario_venta', 
        'fecha_venta',
        'precio_venta_final', 
        'metodo_pago', 
        'comprobante', 
        'observaciones'
    ];
    
    protected $casts = [
        'precio_venta_final' => 'decimal:2',
        'fecha_venta' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
    
    const METODOS_PAGO = [
        'efectivo' => 'Efectivo',
        'transferencia' => 'Transferencia',
        'tarjeta' => 'Tarjeta',
        'mixto' => 'Mixto'
    ];
    
    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'id_pedido', 'id_pedido');
    }
    
    public function usuario()
    {
        return $this->belongsTo(User::class, 'id_usuario_venta', 'id_usuario');
    }
    
    public function getPrecioFormateadoAttribute()
    {
        return 'Bs ' . number_format($this->precio_venta_final, 2);
    }
    
    public function getMetodoPagoNombreAttribute()
    {
        return self::METODOS_PAGO[$this->metodo_pago] ?? $this->metodo_pago;
    }
}