@extends('layouts.app')

@section('title', 'Ventas')

@section('content')

<style>
    .vt { --vt-border:var(--border); --vt-muted:var(--text-muted); --vt-soft:var(--surface-2); }
    .vt-eyebrow { font-size:.75rem; font-weight:600; letter-spacing:.08em; text-transform:uppercase; color:var(--vt-muted); }
    .vt-title   { font-size:1.6rem; font-weight:700; margin:0; }
    .vt-sub     { color:var(--vt-muted); margin:0; }

    .vt-card { border:1px solid var(--vt-border); border-radius:14px; background:var(--surface); overflow:hidden; }
    .vt-table { margin:0; }
    .vt-table thead th { font-size:.72rem; text-transform:uppercase; letter-spacing:.05em; color:var(--vt-muted);
                         font-weight:600; background:var(--vt-soft); border-bottom:1px solid var(--vt-border); white-space:nowrap; padding:.8rem 1rem; }
    .vt-table td { padding:.85rem 1rem; vertical-align:middle; border-color:var(--vt-border); }
    .vt-row { cursor:pointer; transition:background .12s; }
    .vt-row:hover { background:var(--primary-soft); }
    .vt-row.is-anulada { opacity:.6; }
    .vt-row.is-anulada .vt-total { text-decoration:line-through; }

    .vt-num   { font-weight:600; font-variant-numeric:tabular-nums; }
    .vt-fecha { line-height:1.25; }
    .vt-fecha small { display:block; color:var(--vt-muted); }

    .vt-persona { display:flex; align-items:center; gap:.6rem; }
    .vt-avatar { width:34px; height:34px; border-radius:50%; background:var(--primary-soft); color:var(--primary); font-weight:700;
                 font-size:.78rem; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
    .vt-avatar.libre { background:var(--surface-3); color:var(--text-muted); }
    .vt-vendedor { color:var(--vt-muted); font-size:.9rem; }

    .vt-total { font-weight:700; font-variant-numeric:tabular-nums; text-align:right; }

    .vt-pill { display:inline-flex; align-items:center; gap:.4rem; padding:.2rem .65rem; border-radius:999px;
               font-size:.78rem; font-weight:600; }
    .vt-pill::before { content:""; width:7px; height:7px; border-radius:50%; background:currentColor; }
    .vt-pill.ok   { background:var(--success-soft); color:var(--success); }
    .vt-pill.bad  { background:var(--danger-soft); color:var(--danger); }
    .vt-pill.neutral { background:var(--surface-3); color:var(--text-2); }

    .vt-go { color:var(--text-muted); font-size:1.1rem; transition:.15s; }
    .vt-row:hover .vt-go { color:var(--primary); transform:translateX(3px); }

    .vt-empty { text-align:center; padding:3.5rem 1rem; color:var(--vt-muted); }
    .vt-empty i { font-size:2.4rem; color:var(--text-soft); }

    .vt-foot { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:.75rem;
               padding:.8rem 1rem; border-top:1px solid var(--vt-border); background:var(--surface-2); font-size:.85rem; color:var(--vt-muted); }
    .vt-foot .pagination { margin:0; }
</style>

<div class="container-fluid px-0 vt">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
        <div>
            <p class="vt-eyebrow mb-1">Operaciones</p>
            <h1 class="vt-title">Ventas</h1>
            <p class="vt-sub">Historial de ventas realizadas en la farmacia.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('ventas.reportes') }}" class="btn btn-outline-secondary">
                <i class="bi bi-bar-chart-line me-1"></i> Reportes
            </a>
            <a href="{{ route('ventas.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> Nueva venta
            </a>
        </div>
    </div>

    {{-- MENSAJES --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <div class="d-flex align-items-center mb-1"><i class="bi bi-exclamation-triangle me-2"></i><strong>Revisa lo siguiente:</strong></div>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- TABLA --}}
    <div class="vt-card">
        <div class="table-responsive">
            <table class="table vt-table">
                <thead>
                    <tr>
                        <th>N° venta</th>
                        <th>Fecha</th>
                        <th>Paciente</th>
                        <th>Vendedor</th>
                        <th class="text-end">Total</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ventas as $venta)
                        @php
                            $nombre = $venta->paciente?->nombreCompleto();
                            $iniciales = $nombre
                                ? collect(preg_split('/\s+/', trim($nombre)))->filter()->take(2)
                                    ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('')
                                : null;
                            $pill = match ($venta->estado) {
                                'completada' => 'ok',
                                'anulada'    => 'bad',
                                default      => 'neutral',
                            };
                            $urlShow = route('ventas.show', $venta);
                        @endphp
                        <tr class="vt-row {{ $venta->estado === 'anulada' ? 'is-anulada' : '' }}"
                            onclick="if (!event.target.closest('a, button')) window.location.href='{{ $urlShow }}'">
                            <td class="vt-num">{{ $venta->numero_venta }}</td>
                            <td class="vt-fecha">
                                {{ $venta->fecha_venta->format('d/m/Y') }}
                                <small>{{ $venta->fecha_venta->format('H:i') }}</small>
                            </td>
                            <td>
                                <div class="vt-persona">
                                    @if ($nombre)
                                        <span class="vt-avatar">{{ $iniciales }}</span>
                                        <span>{{ $nombre }}</span>
                                    @else
                                        <span class="vt-avatar libre"><i class="bi bi-person"></i></span>
                                        <span class="text-muted">Venta libre</span>
                                    @endif
                                </div>
                            </td>
                            <td class="vt-vendedor">{{ $venta->usuario?->name ?? '—' }}</td>
                            <td class="vt-total">${{ number_format($venta->total, 0, ',', '.') }}</td>
                            <td><span class="vt-pill {{ $pill }}">{{ ucfirst($venta->estado) }}</span></td>
                            <td class="text-end">
                                <a href="{{ $urlShow }}" class="vt-go" title="Ver detalle" aria-label="Ver venta {{ $venta->numero_venta }}">
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="vt-empty">
                                    <i class="bi bi-receipt"></i>
                                    <p class="mt-2 mb-3">Aún no hay ventas registradas.</p>
                                    <a href="{{ route('ventas.create') }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-plus-lg me-1"></i> Registrar la primera venta
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($ventas->count())
            <div class="vt-foot">
                <span>
                    @if (method_exists($ventas, 'total'))
                        Mostrando {{ $ventas->firstItem() }}–{{ $ventas->lastItem() }} de {{ $ventas->total() }} ventas
                    @else
                        {{ $ventas->count() }} ventas en esta página
                    @endif
                </span>
                {{ $ventas->links() }}
            </div>
        @endif
    </div>

</div>
@endsection