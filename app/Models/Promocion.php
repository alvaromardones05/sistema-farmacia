<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promocion extends Model
{
    use HasFactory;

    protected $table = 'promociones';

    protected $fillable = [
        'nombre', 'tipo', 'producto_id', 'valor',
        'fecha_inicio', 'fecha_fin', 'solo_con_rut', 'activo', 'observaciones',
    ];

    protected $casts = [
        'valor' => 'decimal:2',
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'solo_con_rut' => 'boolean',
        'activo' => 'boolean',
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

    public function scopeVigentes($query)
    {
        $hoy = today()->toDateString();

        return $query->where('activo', true)
            ->whereDate('fecha_inicio', '<=', $hoy)
            ->where(fn ($q) => $q->whereNull('fecha_fin')->orWhereDate('fecha_fin', '>=', $hoy));
    }

    public function getEtiquetaAttribute(): string
    {
        $valor = (float) $this->valor;

        if ($this->tipo === 'porcentaje') {
            return '-' . rtrim(rtrim(number_format($valor, 2, ',', ''), '0'), ',') . '%';
        }

        if ($valor <= 0) {
            return '2ª unidad gratis';
        }

        return '2ª unidad a $' . number_format($valor, fmod($valor, 1) == 0 ? 0 : 2, ',', '.');
    }

    public function getEstadoVisibleAttribute(): string
    {
        if (! $this->activo) return 'Inactiva';
        if ($this->fecha_inicio->isFuture()) return 'Programada';
        if ($this->fecha_fin && $this->fecha_fin->copy()->endOfDay()->isPast()) return 'Vencida';

        return 'Vigente';
    }
}
