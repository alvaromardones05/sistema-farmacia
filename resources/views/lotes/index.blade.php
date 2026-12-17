@extends('layouts.app')

@section('title', 'Lotes')

@section('content')

<style>
    .lt { --lt-border:#e5e7eb; --lt-muted:#6b7280; --lt-soft:#f9fafb; }
    .lt-eyebrow { font-size:.75rem; font-weight:600; letter-spacing:.08em; text-transform:uppercase; color:var(--lt-muted); }
    .lt-title   { font-size:1.6rem; font-weight:700; margin:0; }
    .lt-sub     { color:var(--lt-muted); margin:0; }

    .lt-card { border:1px solid var(--lt-border); border-radius:14px; background:#fff; overflow:hidden; }
    .lt-toolbar { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:.75rem;
                  padding:.85rem 1rem; border-bottom:1px solid var(--lt-border); background:var(--lt-soft); }
    .lt-search { position:relative; }
    .lt-search i { position:absolute; left:.7rem; top:50%; transform:translateY(-50%); color:var(--lt-muted); }
    .lt-search input { padding-left:2.1rem; min-width:280px; }

    .lt-table { margin:0; }
    .lt-table thead th { font-size:.72rem; text-transform:uppercase; letter-spacing:.05em; color:var(--lt-muted);
                         font-weight:600; background:#fff; border-bottom:1px solid var(--lt-border); white-space:nowrap; padding:.8rem 1rem; }
    .lt-table td { padding:.85rem 1rem; vertical-align:middle; border-color:var(--lt-border); }
    .lt-table tbody tr:hover { background:var(--lt-soft); }
    .lt-row.is-agotado { opacity:.6; }

    .lt-prod { font-weight:600; }
    .lt-lote { font-family:ui-monospace,SFMono-Regular,Menlo,monospace; font-size:.8rem; color:var(--lt-muted); }

    .lt-venc { line-height:1.25; }
    .lt-venc small { display:block; font-weight:600; }
    .lt-venc .ok     { color:#047857; }
    .lt-venc .info   { color:#0369a1; }
    .lt-venc .warn   { color:#b45309; }
    .lt-venc .danger { color:#b91c1c; }

    .lt-qty { font-size:1.2rem; font-weight:700; font-variant-numeric:tabular-nums; }
    .lt-qty.cero { color:#9ca3af; }

    .lt-chips { display:flex; flex-wrap:wrap; gap:.3rem; }
    .lt-chip { display:inline-flex; align-items:center; gap:.3rem; background:#f3f4f6; color:#374151;
               border-radius:8px; padding:.15rem .55rem; font-size:.78rem; }
    .lt-chip b { font-variant-numeric:tabular-nums; }

    .lt-pill { display:inline-flex; align-items:center; gap:.4rem; padding:.2rem .65rem; border-radius:999px; font-size:.78rem; font-weight:600; }
    .lt-pill::before { content:""; width:7px; height:7px; border-radius:50%; background:currentColor; }
    .lt-pill.ok      { background:#ecfdf5; color:#047857; }
    .lt-pill.bad     { background:#fef2f2; color:#b91c1c; }
    .lt-pill.neutral { background:#f3f4f6; color:#4b5563; }

    .lt-acciones { display:flex; gap:.35rem; justify-content:flex-end; }
    .lt-icon-btn { width:34px; height:34px; display:inline-flex; align-items:center; justify-content:center;
                   border-radius:8px; border:1px solid var(--lt-border); background:#fff; color:#374151; transition:.12s; padding:0; }
    .lt-icon-btn:hover { background:#eff6ff; color:#2563eb; border-color:#bfdbfe; }
    .lt-icon-btn.danger:hover { background:#fef2f2; color:#dc2626; border-color:#fecaca; }

    .lt-empty { text-align:center; padding:3.5rem 1rem; color:var(--lt-muted); }
    .lt-empty i { font-size:2.4rem; color:#cbd5e1; }

    .lt-foot { display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:.75rem;
               padding:.8rem 1rem; border-top:1px solid var(--lt-border); font-size:.85rem; color:var(--lt-muted); }
    .lt-foot .pagination { margin:0; }
</style>

<div class="container-fluid px-0 lt">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
        <div>
            <p class="lt-eyebrow mb-1">Inventario</p>
            <h1 class="lt-title">Lotes</h1>
            <p class="lt-sub">Lotes recibidos, su vencimiento y dónde están almacenados.</p>
        </div>
        <a href="{{ route('lotes.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Nuevo lote
        </a>
    </div>

    {{-- MENSAJES --}}
    @if (session('success'))
        <div class="alert alert-success d-flex align-items-center">
            <i class="bi bi-check-circle me-2"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger d-flex align-items-center">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    {{-- TABLA --}}
    <div class="lt-card">

        <div class="lt-toolbar">
            <div class="lt-search">
                <i class="bi bi-search"></i>
                <input type="search" id="lt-filtro" class="form-control form-control-sm"
                       placeholder="Buscar producto, lote o ubicación..." aria-label="Buscar lotes">
            </div>
            <span class="small text-muted">
                @if (method_exists($lotes, 'total'))
                    {{ $lotes->total() }} {{ $lotes->total() === 1 ? 'lote' : 'lotes' }} en total
                @else
                    {{ $lotes->count() }} lotes
                @endif
            </span>
        </div>

        <div class="table-responsive">
            <table class="table lt-table">
                <thead>
                    <tr>
                        <th>Producto / Lote</th>
                        <th>Vencimiento</th>
                        <th class="text-end">Cantidad</th>
                        <th>Ubicación</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($lotes as $lote)
                        @php
                            $dias = (int) now()->startOfDay()->diffInDays($lote->fecha_vencimiento->startOfDay(), false);
                            if ($dias < 0)        { $vc = 'danger'; $vt = 'Vencido hace ' . abs($dias) . ' ' . (abs($dias) === 1 ? 'día' : 'días'); }
                            elseif ($dias === 0)  { $vc = 'danger'; $vt = 'Vence hoy'; }
                            elseif ($dias <= 30)  { $vc = 'warn';   $vt = 'En ' . $dias . ' ' . ($dias === 1 ? 'día' : 'días'); }
                            elseif ($dias <= 90)  { $vc = 'info';   $vt = 'En ' . $dias . ' días'; }
                            else                  { $vc = 'ok';     $vt = 'En ' . round($dias / 30) . ' meses'; }

                            $pill = match ($lote->estado) {
                                'activo'  => 'ok',
                                'vencido' => 'bad',
                                default   => 'neutral',
                            };

                            $cantidad = (int) $lote->stockTotal();
                            $ubicaciones = $lote->stock->map(fn ($s) => ($s->ubicacion->nombre ?? 'Sin ubicación'));
                        @endphp
                        <tr class="lt-row {{ $lote->estado === 'agotado' ? 'is-agotado' : '' }}"
                            data-buscar="{{ \Illuminate\Support\Str::ascii(\Illuminate\Support\Str::lower(($lote->producto->nombre ?? '') . ' ' . $lote->numero_lote . ' ' . $ubicaciones->implode(' '))) }}">
                            <td>
                                <div class="lt-prod">{{ $lote->producto->nombre ?? 'N/A' }}</div>
                                <div class="lt-lote">{{ $lote->numero_lote }}</div>
                            </td>

                            <td class="lt-venc">
                                {{ $lote->fecha_vencimiento->format('d/m/Y') }}
                                <small class="{{ $vc }}">{{ $vt }}</small>
                            </td>

                            <td class="text-end">
                                <span class="lt-qty {{ $cantidad === 0 ? 'cero' : '' }}">{{ $cantidad }}</span>
                            </td>

                            <td>
                                <div class="lt-chips">
                                    @forelse ($lote->stock as $stock)
                                        <span class="lt-chip">
                                            <i class="bi bi-geo-alt"></i>
                                            {{ $stock->ubicacion->nombre ?? 'Sin ubicación' }}
                                            <b>· {{ (int) $stock->cantidad }}</b>
                                        </span>
                                    @empty
                                        <span class="text-muted small">Sin ubicación</span>
                                    @endforelse
                                </div>
                            </td>

                            <td><span class="lt-pill {{ $pill }}">{{ ucfirst($lote->estado) }}</span></td>

                            <td>
                                <div class="lt-acciones">
                                    <a href="{{ route('lotes.edit', $lote) }}" class="lt-icon-btn" title="Editar lote" aria-label="Editar lote {{ $lote->numero_lote }}">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('lotes.destroy', $lote) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Eliminar el lote {{ $lote->numero_lote }}? Esta acción no se puede deshacer.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="lt-icon-btn danger" title="Eliminar lote" aria-label="Eliminar lote {{ $lote->numero_lote }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="lt-empty">
                                    <i class="bi bi-box-seam"></i>
                                    <p class="mt-2 mb-3">Aún no hay lotes registrados.</p>
                                    <a href="{{ route('lotes.create') }}" class="btn btn-primary btn-sm">
                                        <i class="bi bi-plus-lg me-1"></i> Registrar el primer lote
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                    <tr id="lt-sin-resultados" hidden>
                        <td colspan="6" class="text-center text-muted py-4">Sin resultados para tu búsqueda.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if ($lotes->count())
            <div class="lt-foot">
                <span>
                    @if (method_exists($lotes, 'total'))
                        Mostrando {{ $lotes->firstItem() }}–{{ $lotes->lastItem() }} de {{ $lotes->total() }}
                    @endif
                </span>
                {{ $lotes->links() }}
            </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('lt-filtro');
    const sinRes = document.getElementById('lt-sin-resultados');
    if (!input) return;

    const normalizar = t => (t || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim();

    input.addEventListener('input', function () {
        const q = normalizar(this.value);
        let visibles = 0;
        document.querySelectorAll('tr.lt-row').forEach(tr => {
            const ok = q === '' || (tr.dataset.buscar || '').includes(q);
            tr.classList.toggle('d-none', !ok);
            if (ok) visibles++;
        });
        sinRes.hidden = !(q !== '' && visibles === 0);
    });
});
</script>
@endsection