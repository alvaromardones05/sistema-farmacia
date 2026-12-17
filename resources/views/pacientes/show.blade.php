@extends('layouts.app')

@section('title', 'Detalle del paciente')

@section('content')

@php
    use Illuminate\Support\Facades\Route;

    $plata  = fn ($n) => '$' . number_format((float) $n, 0, ',', '.');
    $nombre = $paciente->nombreCompleto();
    $iniciales = collect(preg_split('/\s+/', trim($nombre)))->filter()->take(2)
        ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
    $edad = $paciente->fecha_nacimiento?->age;

    // Resumen de compras (solo ventas completadas)
    $ventasOrdenadas = $paciente->ventas->sortByDesc('fecha_venta');
    $completadas     = $paciente->ventas->where('estado', 'completada');
    $totalGastado    = $completadas->sum('total');
    $ticketPromedio  = $completadas->count() ? $totalGastado / $completadas->count() : 0;
    $ultimaCompra    = $completadas->sortByDesc('fecha_venta')->first();

    $urlEditar = Route::has('pacientes.edit') ? route('pacientes.edit', $paciente) : null;
    // Solo si tu ventas.create lee ?paciente_id; si no, simplemente abre la pantalla de venta
    $urlVenta  = Route::has('ventas.create') ? route('ventas.create', ['paciente_id' => $paciente->id]) : null;

    $pillVenta = fn ($e) => match ($e) { 'completada' => 'ok', 'anulada' => 'bad', default => 'neutral' };
    $pillReceta = fn ($e) => match ($e) {
        'aprobada', 'vigente', 'dispensada' => 'ok',
        'rechazada', 'vencida', 'anulada'   => 'bad',
        'pendiente'                         => 'warn',
        default                             => 'neutral',
    };
@endphp

<style>
    .pd { --pd-border:#e5e7eb; --pd-muted:#6b7280; --pd-soft:#f9fafb; }
    .pd-card { border:1px solid var(--pd-border); border-radius:14px; background:#fff; overflow:hidden; }
    .pd-card-head { display:flex; justify-content:space-between; align-items:center; padding:.8rem 1.1rem;
                    border-bottom:1px solid var(--pd-border); background:var(--pd-soft); font-weight:600; }
    .pd-card-head small { font-weight:500; color:var(--pd-muted); }

    /* Hero */
    .pd-hero { display:flex; align-items:center; gap:1.1rem; flex-wrap:wrap; }
    .pd-avatar { width:68px; height:68px; border-radius:50%; background:#e0e7ff; color:#3730a3; font-weight:700;
                 font-size:1.5rem; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
    .pd-nombre { font-size:1.6rem; font-weight:700; margin:0; line-height:1.15; }
    .pd-meta { color:var(--pd-muted); font-size:.92rem; display:flex; flex-wrap:wrap; gap:.4rem 1rem; margin-top:.3rem; }
    .pd-tag { display:inline-flex; align-items:center; gap:.35rem; padding:.18rem .6rem; border-radius:999px; font-size:.78rem; font-weight:600; }
    .pd-tag.conv  { background:#eff6ff; color:#1d4ed8; }
    .pd-tag.libre { background:#f3f4f6; color:#6b7280; }

    /* KPIs */
    .pd-kpis { display:grid; grid-template-columns:repeat(auto-fit,minmax(190px,1fr)); gap:.9rem; }
    .pd-kpi { border:1px solid var(--pd-border); border-radius:14px; background:#fff; padding:1rem 1.1rem; }
    .pd-kpi-top { display:flex; justify-content:space-between; align-items:center; color:var(--pd-muted); font-size:.82rem; font-weight:600; }
    .pd-kpi-top i { font-size:1.15rem; color:#2563eb; }
    .pd-kpi-n { font-size:1.6rem; font-weight:700; margin-top:.3rem; font-variant-numeric:tabular-nums; }
    .pd-kpi-sub { font-size:.78rem; color:var(--pd-muted); }

    /* Datos */
    .pd-dl { margin:0; padding:.4rem 1.1rem 1rem; }
    .pd-dl-item { display:flex; gap:.8rem; padding:.65rem 0; border-bottom:1px dashed var(--pd-border); }
    .pd-dl-item:last-child { border-bottom:none; }
    .pd-dl-item i { color:#9ca3af; width:1.2rem; text-align:center; margin-top:.15rem; }
    .pd-dl-item small { display:block; color:var(--pd-muted); font-size:.72rem; text-transform:uppercase; letter-spacing:.04em; }

    /* Tablas */
    .pd-table { margin:0; }
    .pd-table thead th { font-size:.72rem; text-transform:uppercase; letter-spacing:.05em; color:var(--pd-muted);
                         font-weight:600; background:#fff; border-bottom:1px solid var(--pd-border); padding:.75rem 1rem; white-space:nowrap; }
    .pd-table td { padding:.75rem 1rem; vertical-align:middle; border-color:var(--pd-border); }
    .pd-table tbody tr:hover { background:var(--pd-soft); }
    .pd-table .num { font-weight:600; font-variant-numeric:tabular-nums; }
    .pd-table .is-anulada { opacity:.6; }
    .pd-table .is-anulada .tot { text-decoration:line-through; }

    .pd-pill { display:inline-flex; align-items:center; gap:.4rem; padding:.2rem .65rem; border-radius:999px; font-size:.78rem; font-weight:600; }
    .pd-pill::before { content:""; width:7px; height:7px; border-radius:50%; background:currentColor; }
    .pd-pill.ok      { background:#ecfdf5; color:#047857; }
    .pd-pill.bad     { background:#fef2f2; color:#b91c1c; }
    .pd-pill.warn    { background:#fffbeb; color:#b45309; }
    .pd-pill.neutral { background:#f3f4f6; color:#4b5563; }

    .pd-empty { text-align:center; padding:2rem 1rem; color:var(--pd-muted); }
    .pd-empty i { font-size:1.8rem; color:#cbd5e1; }
</style>

<div class="container-fluid px-0 pd">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
        <div class="pd-hero">
            <span class="pd-avatar">{{ $iniciales }}</span>
            <div>
                <h1 class="pd-nombre">{{ $nombre }}</h1>
                <div class="pd-meta">
                    <span><i class="bi bi-person-vcard me-1"></i>{{ $paciente->rut }}</span>
                    @if (!is_null($edad))
                        <span><i class="bi bi-cake2 me-1"></i>{{ $edad }} años</span>
                    @endif
                    @if ($paciente->convenio)
                        <span class="pd-tag conv"><i class="bi bi-shield-check"></i> {{ $paciente->convenio->nombre }}</span>
                    @else
                        <span class="pd-tag libre">Particular / sin convenio</span>
                    @endif
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('pacientes.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Volver
            </a>
            @if ($urlEditar)
                <a href="{{ $urlEditar }}" class="btn btn-outline-secondary">
                    <i class="bi bi-pencil me-1"></i> Editar
                </a>
            @endif
            @if ($urlVenta)
                <a href="{{ $urlVenta }}" class="btn btn-primary">
                    <i class="bi bi-cart-plus me-1"></i> Nueva venta
                </a>
            @endif
        </div>
    </div>

    {{-- RESUMEN --}}
    <div class="pd-kpis mb-4">
        <div class="pd-kpi">
            <div class="pd-kpi-top"><span>Compras</span><i class="bi bi-receipt"></i></div>
            <div class="pd-kpi-n">{{ $completadas->count() }}</div>
            <div class="pd-kpi-sub">ventas completadas</div>
        </div>
        <div class="pd-kpi">
            <div class="pd-kpi-top"><span>Total gastado</span><i class="bi bi-cash-coin"></i></div>
            <div class="pd-kpi-n">{{ $plata($totalGastado) }}</div>
            <div class="pd-kpi-sub">sin contar anuladas</div>
        </div>
        <div class="pd-kpi">
            <div class="pd-kpi-top"><span>Ticket promedio</span><i class="bi bi-graph-up"></i></div>
            <div class="pd-kpi-n">{{ $completadas->count() ? $plata($ticketPromedio) : '—' }}</div>
            <div class="pd-kpi-sub">por compra</div>
        </div>
        <div class="pd-kpi">
            <div class="pd-kpi-top"><span>Última compra</span><i class="bi bi-calendar-check"></i></div>
            <div class="pd-kpi-n" style="font-size:1.25rem; padding-top:.3rem;">
                {{ $ultimaCompra ? $ultimaCompra->fecha_venta->format('d/m/Y') : '—' }}
            </div>
            <div class="pd-kpi-sub">{{ $ultimaCompra ? $ultimaCompra->fecha_venta->diffForHumans() : 'Sin compras aún' }}</div>
        </div>
    </div>

    {{-- DATOS --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-7">
            <div class="pd-card h-100">
                <div class="pd-card-head">Datos personales</div>
                <div class="pd-dl">
                    <div class="pd-dl-item"><i class="bi bi-calendar-event"></i>
                        <div><small>Fecha de nacimiento</small>{{ $paciente->fecha_nacimiento?->format('d/m/Y') ?? '—' }}</div></div>
                    <div class="pd-dl-item"><i class="bi bi-telephone"></i>
                        <div><small>Teléfono</small>{{ $paciente->telefono ?? '—' }}</div></div>
                    <div class="pd-dl-item"><i class="bi bi-envelope"></i>
                        <div><small>Email</small>{{ $paciente->email ?? '—' }}</div></div>
                    <div class="pd-dl-item"><i class="bi bi-geo-alt"></i>
                        <div><small>Dirección</small>
                            {{ collect([$paciente->direccion, $paciente->ciudad])->filter()->implode(', ') ?: '—' }}</div></div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="pd-card h-100">
                <div class="pd-card-head">Convenio</div>
                <div class="pd-dl">
                    <div class="pd-dl-item"><i class="bi bi-shield-check"></i>
                        <div><small>Convenio</small>{{ $paciente->convenio?->nombre ?? 'Particular / sin convenio' }}</div></div>
                    <div class="pd-dl-item"><i class="bi bi-hash"></i>
                        <div><small>N° póliza</small>{{ $paciente->numero_poliza ?? '—' }}</div></div>
                </div>
            </div>
        </div>
    </div>

    {{-- HISTORIAL DE VENTAS --}}
    <div class="pd-card mb-4">
        <div class="pd-card-head">
            <span>Historial de ventas</span>
            <small>{{ $paciente->ventas->count() }} {{ $paciente->ventas->count() === 1 ? 'registro' : 'registros' }}</small>
        </div>
        <div class="table-responsive">
            <table class="table pd-table">
                <thead>
                    <tr><th>N° venta</th><th>Fecha</th><th class="text-end">Total</th><th>Estado</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse ($ventasOrdenadas as $venta)
                        <tr class="{{ $venta->estado === 'anulada' ? 'is-anulada' : '' }}">
                            <td class="num">{{ $venta->numero_venta }}</td>
                            <td>{{ $venta->fecha_venta->format('d/m/Y') }}
                                <small class="text-muted ms-1">{{ $venta->fecha_venta->format('H:i') }}</small></td>
                            <td class="num tot text-end">{{ $plata($venta->total) }}</td>
                            <td><span class="pd-pill {{ $pillVenta($venta->estado) }}">{{ ucfirst($venta->estado) }}</span></td>
                            <td class="text-end">
                                @if (Route::has('ventas.show'))
                                    <a href="{{ route('ventas.show', $venta) }}" class="btn btn-sm btn-outline-secondary">Ver</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><div class="pd-empty"><i class="bi bi-receipt"></i><p class="mt-2 mb-0">Sin ventas registradas.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- RECETAS --}}
    <div class="pd-card">
        <div class="pd-card-head">
            <span>Recetas</span>
            <small>{{ $paciente->recetas->count() }} {{ $paciente->recetas->count() === 1 ? 'registro' : 'registros' }}</small>
        </div>
        <div class="table-responsive">
            <table class="table pd-table">
                <thead>
                    <tr><th>N° receta</th><th>Fecha emisión</th><th>Tipo</th><th>Estado</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse ($paciente->recetas->sortByDesc('fecha_emision') as $receta)
                        <tr>
                            <td class="num">{{ $receta->numero_receta }}</td>
                            <td>{{ $receta->fecha_emision->format('d/m/Y') }}</td>
                            <td>{{ ucfirst($receta->tipo) }}</td>
                            <td><span class="pd-pill {{ $pillReceta($receta->estado) }}">{{ ucfirst($receta->estado) }}</span></td>
                            <td class="text-end">
                                @if (Route::has('recetas.show'))
                                    <a href="{{ route('recetas.show', $receta) }}" class="btn btn-sm btn-outline-secondary">Ver</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5"><div class="pd-empty"><i class="bi bi-file-earmark-medical"></i><p class="mt-2 mb-0">Sin recetas registradas.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection