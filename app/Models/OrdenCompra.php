<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrdenCompra extends Model
{
    use HasFactory;

    protected $table = 'ordenes_compra';

    protected $fillable = [
        'numero_orden',
        'proveedor_id',
        'fecha_orden',
        'fecha_entrega_esperada',
        'estado',
        'usuario_id',
        'orden_origen_id',
        'observaciones',
    ];

    protected $casts = [
        'fecha_orden' => 'datetime',
        'fecha_entrega_esperada' => 'datetime',
    ];

    // Relaciones
    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'proveedor_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function detalles()
    {
        return $this->hasMany(OrdenCompraDetalle::class, 'orden_compra_id');
    }

    public function recepciones()
    {
        return $this->hasMany(RecepcionMercaderia::class, 'orden_compra_id');
    }

    public function ordenOrigen()
    {
        return $this->belongsTo(OrdenCompra::class, 'orden_origen_id');
    }

    public function ordenesReposicion()
    {
        return $this->hasMany(OrdenCompra::class, 'orden_origen_id');
    }

    public function cierresSaldo()
    {
        return $this->hasMany(CierreSaldoCompra::class, 'orden_compra_id');
    }

    public function tieneRecepcionPendiente(): bool
    {
        return $this->recepciones()->where('estado', 'pendiente')->exists();
    }

    public function tieneSaldoPendiente(): bool
    {
        return $this->detalles
            ->where('estado_linea', '!=', 'cancelada')
            ->contains(fn (OrdenCompraDetalle $detalle) => $detalle->cantidadPendiente() > 0);
    }

    public function puedeRecibirMercaderia(): bool
    {
        return in_array($this->estado, ['pendiente', 'confirmada', 'parcial'])
            && !$this->tieneRecepcionPendiente()
            && $this->detalles
                ->where('estado_linea', '!=', 'cancelada')
                ->contains(fn (OrdenCompraDetalle $detalle) => $detalle->cantidadPendiente() > 0);
    }
}
