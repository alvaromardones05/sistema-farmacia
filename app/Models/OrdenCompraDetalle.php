<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrdenCompraDetalle extends Model
{
    use HasFactory;

    protected $table = 'orden_compra_detalle';

    protected $fillable = [
        'orden_compra_id',
        'producto_id',
        'cantidad_solicitada',
        'precio_unitario',
        'cantidad_recibida',
        'cantidad_cerrada',
        'estado_linea',
    ];

    protected $casts = [
        'precio_unitario' => 'decimal:2',
        'cantidad_solicitada' => 'integer',
        'cantidad_recibida' => 'integer',
        'cantidad_cerrada' => 'integer',
    ];

    // Relaciones
    public function ordenCompra()
    {
        return $this->belongsTo(OrdenCompra::class, 'orden_compra_id');
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    public function cierresSaldo()
    {
        return $this->hasMany(CierreSaldoCompra::class, 'orden_compra_detalle_id');
    }

    public function cantidadPendiente(): int
    {
        return max(
            0,
            (int) $this->cantidad_solicitada
            - (int) $this->cantidad_recibida
            - (int) $this->cantidad_cerrada
        );
    }

    public function getCantidadPendienteAttribute(): int
    {
        return $this->cantidadPendiente();
    }
}