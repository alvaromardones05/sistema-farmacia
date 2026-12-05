<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CierreSaldoCompra extends Model
{
    use HasFactory;

    protected $table = 'cierres_saldo_compra';

    protected $fillable = [
        'orden_compra_id',
        'orden_compra_detalle_id',
        'cantidad_cerrada',
        'tipo',
        'numero_documento',
        'observacion',
        'monto',
        'usuario_id',
        'orden_reposicion_id',
        'fecha_cierre',
    ];

    protected $casts = [
        'cantidad_cerrada' => 'integer',
        'monto' => 'integer',
        'fecha_cierre' => 'datetime',
    ];

    public function ordenCompra()
    {
        return $this->belongsTo(OrdenCompra::class, 'orden_compra_id');
    }

    public function detalle()
    {
        return $this->belongsTo(OrdenCompraDetalle::class, 'orden_compra_detalle_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function ordenReposicion()
    {
        return $this->belongsTo(OrdenCompra::class, 'orden_reposicion_id');
    }
}
