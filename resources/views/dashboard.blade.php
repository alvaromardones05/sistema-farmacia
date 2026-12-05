@extends('layouts.app')
@section('title', 'Dashboard')
@push('styles')
<style>
/* =========================================================
   TOKENS LOCALES (aliases al layout + violeta en dark)
   ========================================================= */
:root {
    --bg:            var(--page-bg);
    --border-strong: var(--border-2);
    --violet:        #7c3aed;
    --violet-soft:   #f3e8ff;
    --radius-sm: 8px;
    --radius:    12px;
    --radius-lg: 16px;
    --shadow-sm: 0 1px 2px rgba(15,23,42,.04), 0 1px 3px rgba(15,23,42,.03);
    --shadow:    0 4px 12px rgba(15,23,42,.06), 0 2px 4px rgba(15,23,42,.04);
}
[data-bs-theme="dark"] {
    --violet:      #a371f7;
    --violet-soft: rgba(163, 113, 247, 0.18);
}

* { -webkit-font-smoothing: antialiased; box-sizing: border-box; }
.app { max-width: 1480px; margin: 0 auto; }

/* =========================================================
   HEADER
   ========================================================= */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 1rem;
    margin-bottom: 1.5rem;
}
.page-header .crumb {
    font-size: .72rem;
    font-weight: 700;
    letter-spacing: .08em;
    text-transform: uppercase;
    color: var(--primary);
    margin-bottom: .35rem;
}
.page-header h1 {
    font-size: 1.55rem;
    font-weight: 800;
    margin: 0 0 .25rem;
    letter-spacing: -.02em;
    color: var(--text);
}
.page-header .subtitle { color: var(--text-muted); margin: 0; font-size: .9rem; }
.header-actions { display: flex; gap: .5rem; align-items: center; flex-wrap: wrap; }

/* =========================================================
   KPI GRID — limpio, blanco, con color en el texto
   ========================================================= */

.kpi-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    margin-bottom: 1.75rem;
}

.kpi {
    --kpi:      var(--primary);
    --kpi-soft: var(--primary-soft);

    position: relative;
    display: flex;
    flex-direction: column;
    gap: .35rem;
    padding: 1rem 1.1rem 1.05rem;
    border-radius: 12px;
    border: 1px solid var(--border);
    background: var(--surface);         /* ← blanco puro, sin mezclas */
    text-decoration: none;
    color: inherit;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);  /* sombra mínima */
    transition: border-color .15s ease, box-shadow .15s ease;
    cursor: pointer;
}

.kpi:hover {
    border-color: var(--border-2);
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
}

.kpi-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.kpi-label {
    font-size: .72rem;
    font-weight: 700;
    letter-spacing: .06em;
    text-transform: uppercase;
    color: var(--kpi);          /* ← label en el color del KPI */
}

.kpi-icon {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
    background: var(--kpi-soft);  /* fondo pastel del icono */
    color: var(--kpi);            /* icono en su color */
}

.kpi-value {
    font-size: 1.75rem;
    font-weight: 800;
    line-height: 1.1;
    letter-spacing: -.025em;
    display: flex;
    align-items: baseline;
    gap: .3rem;
    color: var(--kpi);          /* ← número en el color del KPI */
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}

.kpi-value small {
    font-size: .72rem;
    font-weight: 500;
    color: var(--text-muted);
}

.kpi-value span { transition: color .3s ease; }
.kpi-value.updated span { color: var(--kpi) !important; }

/* Colores por icono — sin fondo de color en toda la card */
.kpi:has(.bi-cash-coin)            { --kpi: var(--success); --kpi-soft: var(--success-soft); }
.kpi:has(.bi-graph-up-arrow)       { --kpi: var(--primary); --kpi-soft: var(--primary-soft); }
.kpi:has(.bi-exclamation-triangle) { --kpi: var(--danger);  --kpi-soft: var(--danger-soft);  }
.kpi:has(.bi-calendar-x)           { --kpi: var(--warning); --kpi-soft: var(--warning-soft); }
.kpi:has(.bi-clipboard-check)      { --kpi: var(--info);    --kpi-soft: var(--info-soft);    }
.kpi:has(.bi-file-medical)         { --kpi: var(--violet);  --kpi-soft: var(--violet-soft);  }
.kpi:has(.bi-arrow-repeat)         { --kpi: var(--accent);  --kpi-soft: var(--accent-light); }

/* En dark, los bordes y valores se ven más saturados */
[data-bs-theme="dark"] .kpi-value { text-shadow: 0 1px 0 rgba(0,0,0,.2); }

/* =========================================================
   CARDS GENÉRICAS
   ========================================================= */
.card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
    position: relative;
}
.card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 1.25rem;
    border-bottom: 1px solid var(--border);
    gap: .5rem;
    flex-wrap: wrap;
    background: var(--surface);
    position: relative;
}
.card-header h3 {
    font-size: .95rem;
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    gap: .55rem;
    color: var(--text);
    letter-spacing: -.01em;
}
.card-header h3 i {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--surface-2);
    font-size: .95rem;
}
.card-body { padding: 1.25rem; }

/* Acento de color por tipo de card (según icono del header) */
.card:has(.bi-graph-up)      .card-header { border-bottom-color: color-mix(in srgb, var(--primary) 30%, var(--border)); }
.card:has(.bi-graph-up)      .card-header h3 i { background: var(--primary-soft); color: var(--primary); }

.card:has(.bi-pie-chart)     .card-header { border-bottom-color: color-mix(in srgb, var(--info) 30%, var(--border)); }
.card:has(.bi-pie-chart)     .card-header h3 i { background: var(--info-soft); color: var(--info); }

.card:has(.bi-bar-chart)     .card-header { border-bottom-color: color-mix(in srgb, var(--success) 30%, var(--border)); }
.card:has(.bi-bar-chart)     .card-header h3 i { background: var(--success-soft); color: var(--success); }

.card:has(.bi-clock-history) .card-header { border-bottom-color: color-mix(in srgb, var(--info) 30%, var(--border)); }
.card:has(.bi-clock-history) .card-header h3 i { background: var(--info-soft); color: var(--info); }

.card:has(.bi-calendar-x)    .card-header { border-bottom-color: color-mix(in srgb, var(--warning) 30%, var(--border)); }
.card:has(.bi-calendar-x)    .card-header h3 i { background: var(--warning-soft); color: var(--warning); }

.card:has(.bi-bell)          .card-header { border-bottom-color: color-mix(in srgb, var(--danger) 30%, var(--border)); }
.card:has(.bi-bell)          .card-header h3 i { background: var(--danger-soft); color: var(--danger); }

/* =========================================================
   LAYOUT DE SECCIONES
   ========================================================= */
.main-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 1.25rem;
    margin-bottom: 1.25rem;
}
@media (max-width: 1100px) { .main-grid { grid-template-columns: 1fr; } }

.charts-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1.25rem;
    margin-top: 1.25rem;
}
@media (max-width: 760px) { .charts-row { grid-template-columns: 1fr; } }

.chart-container { position: relative; height: 240px; padding: .5rem 0 0; }
.chart-container.tall  { height: 300px; }
.chart-container.short { height: 220px; }
.chart-container canvas {
    display: block !important;
    width: 100% !important;
    height: 100% !important;
}

.bottom-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 1.25rem;
}
@media (max-width: 1100px) { .bottom-grid { grid-template-columns: 1fr; } }

/* =========================================================
   TIMELINE (Actividad reciente)
   ========================================================= */
.timeline {
    padding: 1.15rem;
    display: flex;
    flex-direction: column;
    gap: 1rem;
    max-height: 340px;
    overflow-y: auto;
}
.tl-item { display: flex; gap: .75rem; position: relative; }
.tl-item:not(:last-child)::before {
    content: '';
    position: absolute;
    left: 14px;
    top: 32px;
    bottom: -18px;
    width: 2px;
    background: var(--border);
}
.tl-dot {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: .8rem;
    flex-shrink: 0;
    background: var(--surface);
    border: 2px solid var(--border);
    position: relative;
    z-index: 1;
}
.tl-dot.exit     { border-color: var(--warning); color: var(--warning); background: var(--warning-soft); }
.tl-dot.transfer { border-color: var(--info);    color: var(--info);    background: var(--info-soft);    }
.tl-dot.entry    { border-color: var(--success); color: var(--success); background: var(--success-soft); }
.tl-body { flex: 1; min-width: 0; padding-top: .1rem; }
.tl-text { font-size: .82rem; line-height: 1.4; margin: 0 0 .2rem; color: var(--text); }
.tl-meta { font-size: .72rem; color: var(--text-muted); }

/* =========================================================
   TABLA SIMPLE (vencimientos)
   ========================================================= */
table.simple-table { width: 100%; border-collapse: collapse; }
.simple-table thead th {
    padding: .7rem 1.1rem;
    text-align: left;
    font-size: .7rem;
    font-weight: 700;
    letter-spacing: .06em;
    text-transform: uppercase;
    color: var(--text-muted);
    background: var(--surface-2);
    border-bottom: 1px solid var(--border);
    white-space: nowrap;
}
.simple-table tbody td {
    padding: .8rem 1.1rem;
    border-bottom: 1px solid var(--border);
    font-size: .82rem;
    color: var(--text);
}
.simple-table tbody tr { transition: background .12s ease; }
.simple-table tbody tr:hover { background: var(--primary-soft); }
.simple-table tbody tr:last-child td { border-bottom: none; }

.venc-badge {
    display: inline-flex;
    align-items: center;
    gap: .25rem;
    padding: .25rem .6rem;
    border-radius: 6px;
    font-size: .72rem;
    font-weight: 700;
}
.venc-badge.urgent { background: var(--danger-soft);  color: var(--danger);  }
.venc-badge.warn   { background: var(--warning-soft); color: var(--warning); }
.venc-badge.ok     { background: var(--success-soft); color: var(--success); }

/* =========================================================
   ALERTAS DEL SISTEMA
   ========================================================= */
.alerts-list {
    padding: 1rem 1.15rem;
    display: flex;
    flex-direction: column;
    gap: .7rem;
}
.alert-item {
    display: flex;
    align-items: flex-start;
    gap: .65rem;
    padding: .75rem .85rem;
    border-radius: 10px;
    font-size: .8rem;
    line-height: 1.4;
    border: 1px solid transparent;
    border-left-width: 3px;
    font-weight: 500;
}
.alert-item strong { font-weight: 700; display: block; margin-bottom: .1rem; }
.alert-item.danger  { background: var(--danger-soft);  color: var(--danger);  border-left-color: var(--danger);  }
.alert-item.warning { background: var(--warning-soft); color: var(--warning); border-left-color: var(--warning); }
[data-bs-theme="dark"] .alert-item { color: var(--text); }
[data-bs-theme="dark"] .alert-item strong { color: var(--text); }

.btn-link-sm {
    background: transparent;
    border: none;
    color: var(--primary);
    font-size: .78rem;
    font-weight: 700;
    cursor: pointer;
    padding: 0;
    text-decoration: none;
    transition: color .15s ease;
}
.btn-link-sm:hover { color: var(--accent); }

/* =========================================================
   TRANSICIÓN SUAVE CUANDO EL AJAX ACTUALIZA KPIs
   ========================================================= */
.kpi-value span { transition: color .3s ease; }

/* =========================================================
   DARK MODE · refuerzos visuales
   ========================================================= */
[data-bs-theme="dark"] .kpi {
    background: color-mix(in srgb, var(--kpi-soft) 35%, var(--surface));
}
[data-bs-theme="dark"] .kpi::after {
    background: radial-gradient(circle, color-mix(in srgb, var(--kpi) 30%, transparent) 0%, transparent 70%);
    opacity: .7;
}
[data-bs-theme="dark"] .tl-dot {
    background: var(--surface-2);
}
[data-bs-theme="dark"] .tl-dot.exit     { background: var(--warning-soft); }
[data-bs-theme="dark"] .tl-dot.transfer { background: var(--info-soft);    }
[data-bs-theme="dark"] .tl-dot.entry    { background: var(--success-soft); }
</style>
@endpush



@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@endpush


@section('content')
<div class="app">
    <header class="page-header">
        <div>
            <h1>Resumen general</h1>
        </div>
        <div class="header-actions">
            @role('Administrador')
                <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary btn-sm" style="border-radius: 8px;">
                    <i class="bi bi-people me-1"></i> Gestionar usuarios
                </a>
            @endrole
        </div>
    </header>

    @if ($esBodeguero)
    <div class="kpi-grid">
        <a class="kpi" href="{{ route('compras.recepciones.index') }}">
            <div class="kpi-head">
                <span class="kpi-label">Recepciones pendientes</span>
                <div class="kpi-icon" style="background:var(--info-soft);color:var(--info);"><i class="bi bi-box-arrow-in-down"></i></div>
            </div>
            <div class="kpi-value"><span data-kpi="recepciones_pendientes">{{ $metricas['recepciones_pendientes'] }}</span><small>pendientes</small></div>
            <span style="font-size: .75rem; color: var(--text-muted);">Registradas por ti y pendientes de revisión</span>
        </a>
    </div>
    @else
    <div class="kpi-grid">
        @if ($puedeVerVentas)
        <a class="kpi" href="{{ $puedeAccederVentas ? route('ventas.index') : '#' }}">
            <div class="kpi-head">
                <span class="kpi-label">Ventas hoy</span>
                <div class="kpi-icon" style="background:var(--success-soft);color:var(--success);"><i class="bi bi-cash-coin"></i></div>
            </div>
            <div class="kpi-value">$<span data-kpi="total_ventas" data-money>{{ number_format($metricas['total_ventas'], 0, ',', '.') }}</span></div>
            <span style="font-size: .75rem; color: var(--text-muted);"><span data-kpi="cantidad_ventas">{{ $metricas['cantidad_ventas'] }}</span> ventas completadas</span>
        </a>

        <a class="kpi" href="{{ $puedeAccederVentas ? route('ventas.index') : '#' }}">
            <div class="kpi-head">
                <span class="kpi-label">Ventas del mes</span>
                <div class="kpi-icon" style="background:var(--primary-soft);color:var(--primary);"><i class="bi bi-graph-up-arrow"></i></div>
            </div>
            <div class="kpi-value">$<span data-kpi="ventas_mes" data-money>{{ number_format($metricas['ventas_mes'] ?? 0, 0, ',', '.') }}</span></div>
            <span style="font-size: .75rem; color: var(--text-muted);">Mes en curso</span>
        </a>
        @endif

        @if ($puedeVerInventario)
        <a class="kpi" href="{{ route('inventario.index') }}">
            <div class="kpi-head">
                <span class="kpi-label">Stock crítico</span>
                <div class="kpi-icon" style="background:var(--danger-soft);color:var(--danger);"><i class="bi bi-exclamation-triangle"></i></div>
            </div>
            <div class="kpi-value" style="color:var(--danger);"><span data-kpi="stock_critico">{{ $metricas['stock_critico'] }}</span><small>productos</small></div>
            <span style="font-size: .75rem; color: var(--text-muted);">Requieren reposición</span>
        </a>

        <a class="kpi" href="{{ route('inventario.proximos-vencer', ['dias' => 30]) }}">
            <div class="kpi-head">
                <span class="kpi-label">Próximos a vencer</span>
                <div class="kpi-icon" style="background:var(--warning-soft);color:var(--warning);"><i class="bi bi-calendar-x"></i></div>
            </div>
            <div class="kpi-value" style="color:var(--warning);"><span data-kpi="lotes_por_vencer">{{ $metricas['lotes_por_vencer'] }}</span><small>lotes</small></div>
            <span style="font-size: .75rem; color: var(--text-muted);">En los próximos 30 días</span>
        </a>
        @endif

        @if ($puedeRevisarDescuadres)
        <a class="kpi" href="{{ route('descuadres-controlados.index') }}">
            <div class="kpi-head">
                <span class="kpi-label">Descuadres</span>
                <div class="kpi-icon" style="background:var(--info-soft);color:var(--info);"><i class="bi bi-clipboard-check"></i></div>
            </div>
            <div class="kpi-value"><span data-kpi="descuadres_pendientes">{{ $metricas['descuadres_pendientes'] }}</span><small>pendientes</small></div>
            <span style="font-size: .75rem; color: var(--text-muted);">Requieren revisión</span>
        </a>
        @endif

        @role('Químico Farmacéutico')
        <a class="kpi" href="{{ route('recetas.index') }}">
            <div class="kpi-head">
                <span class="kpi-label">Recetas pendientes</span>
                <div class="kpi-icon" style="background:var(--violet-soft);color:var(--violet);"><i class="bi bi-file-medical"></i></div>
            </div>
            <div class="kpi-value"><span data-kpi="recetas_pendientes">{{ $metricas['recetas_pendientes'] ?? 0 }}</span><small>controlados</small></div>
            <span style="font-size: .75rem; color: var(--text-muted);">Requieren aprobación</span>
        </a>
        @endrole

        @if ($puedeVerCanjes)
        <a class="kpi" href="{{ route('inventario.canjes.index', ['estado' => $esQuimico ? 'pendiente' : 'activos']) }}">
            <div class="kpi-head">
                <span class="kpi-label">{{ $esQuimico ? 'Canjes por autorizar' : 'Canjes en curso' }}</span>
                <div class="kpi-icon" style="background:var(--primary-soft);color:var(--primary);"><i class="bi bi-arrow-repeat"></i></div>
            </div>
            <div class="kpi-value"><span data-kpi="canjes">{{ $metricas['canjes'] }}</span><small>{{ $esQuimico ? 'solicitudes' : 'canjes' }}</small></div>
            <span style="font-size: .75rem; color: var(--text-muted);">{{ $esQuimico ? 'Esperan tu autorización' : 'Con pasos por completar' }}</span>
        </a>
        @endif
    </div>

    <div class="main-grid">
        <div>
            <div class="card">
                <div class="card-header"><h3><i class="bi bi-graph-up text-primary"></i> Ventas últimos 14 días</h3></div>
                <div class="card-body"><div class="chart-container tall"><canvas id="salesChart"></canvas></div></div>
            </div>
            <div class="charts-row">
                <div class="card">
                    <div class="card-header"><h3><i class="bi bi-pie-chart text-info"></i> Distribución de stock</h3></div>
                    <div class="card-body"><div class="chart-container short"><canvas id="stockChart"></canvas></div></div>
                </div>
                <div class="card">
                    <div class="card-header"><h3><i class="bi bi-bar-chart text-success"></i> Top productos del mes</h3></div>
                    <div class="card-body"><div class="chart-container short"><canvas id="topProductsChart"></canvas></div></div>
                </div>
            </div>
        </div>

        <aside>
            <div class="card">
                <div class="card-header">
                    <h3><i class="bi bi-clock-history text-info"></i> Actividad reciente</h3>
                </div>
                <div class="timeline">
                    <div class="tl-item">
                        <div class="tl-dot exit"><i class="bi bi-cart-check"></i></div>
                        <div class="tl-body">
                            <p class="tl-text"><strong>Venta #00124</strong> · 5 productos · $12.400</p>
                            <div class="tl-meta">por M. González <span class="sep">·</span> hace 5 min</div>
                        </div>
                    </div>
                    <div class="tl-item">
                        <div class="tl-dot transfer"><i class="bi bi-arrow-left-right"></i></div>
                        <div class="tl-body">
                            <p class="tl-text"><strong>Traslado</strong> · 100 uds de Bodega → Vitrina</p>
                            <div class="tl-meta">por J. Pérez <span class="sep">·</span> hace 12 min</div>
                        </div>
                    </div>
                    <div class="tl-item">
                        <div class="tl-dot entry"><i class="bi bi-box-arrow-in-down"></i></div>
                        <div class="tl-body">
                            <p class="tl-text"><strong>Recepción aprobada</strong> · 200 uds ingresadas a stock</p>
                            <div class="tl-meta">por J. Pérez <span class="sep">·</span> hace 40 min</div>
                        </div>
                    </div>
                </div>
            </div>
        </aside>
    </div>

    <div class="bottom-grid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3><i class="bi bi-calendar-x text-warning"></i> Próximos vencimientos</h3>
                        <a href="{{ route('inventario.proximos-vencer') }}" class="btn-link-sm">Ver todos</a>
                    </div>
                    <table class="simple-table">
                        <thead>
                            <tr>
                                <th>Lote / Serie</th>
                                <th>Producto</th>
                                <th class="text-end">Stock Comercial</th>
                                <th>Vence</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($lotesPorVencer as $lote)
                                @php
                                    $fechaVenc = \Carbon\Carbon::parse($lote->fecha_vencimiento)->startOfDay();
                                    $dias = now()->startOfDay()->diffInDays($fechaVenc, false);
                                    $badgeClass = $dias <= 7 ? 'urgent' : ($dias <= 30 ? 'warn' : 'ok');
                                    $badgeIcon = $dias <= 7 ? 'bi-exclamation-circle' : ($dias <= 30 ? 'bi-clock' : 'bi-check-circle');
                                @endphp
                                <tr>
                                    <td><strong style="font-family:monospace;">{{ $lote->numero_lote }}</strong></td>
                                    <td>{{ $lote->producto?->nombre ?? 'Desconocido' }}</td>
                                    <td class="text-end">{{ (int) $lote->stock_comercial }} uds</td>
                                    <td>
                                        <span class="venc-badge {{ $badgeClass }}">
                                            <i class="bi {{ $badgeIcon }}"></i>
                                            {{ $dias < 0 ? 'Vencido' : ($dias === 0 ? 'Vence hoy' : $dias . ' días') }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">No hay lotes próximos a vencer.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3><i class="bi bi-bell text-info"></i> Alertas del sistema</h3></div>
            <div class="alerts-list">
                <div class="alert-item danger">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div><strong>Stock crítico detectado.</strong> Revisa el inventario para reabastecer.</div>
                </div>
                <div class="alert-item warning">
                    <i class="bi bi-clock-fill"></i>
                    <div><strong>Lotes próximos a vencer.</strong> Prioriza su salida en vitrina o gestiona canje.</div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>




<script>
document.addEventListener('DOMContentLoaded', function () {

    // ==========================================
    // ACTUALIZACIÓN AUTOMÁTICA DE KPI
    // ==========================================

    const urlKpis = @json(route('dashboard.kpis'));
    const INTERVALO = 30000;

    async function actualizarKpis() {
        if (document.hidden) return;

        try {
            const respuesta = await fetch(urlKpis, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });

            if (!respuesta.ok) {
                console.error('Error actualizando KPI:', respuesta.status);
                return;
            }

            const datos = await respuesta.json();

            document.querySelectorAll('[data-kpi]').forEach(function (el) {
                const valor = datos[el.dataset.kpi];

                if (valor === null || valor === undefined) return;

                const contenedor = el.closest('.kpi-value');

                el.textContent = el.hasAttribute('data-money')
                    ? Number(valor).toLocaleString('es-CL', {
                        maximumFractionDigits: 0
                    })
                    : valor;

                if (contenedor) {
                    contenedor.classList.add('updated');

                    setTimeout(function () {
                        contenedor.classList.remove('updated');
                    }, 1000);
                }
            });

        } catch (error) {
            console.error('No se pudieron actualizar los KPI:', error);
        }
    }

    actualizarKpis();
    setInterval(actualizarKpis, INTERVALO);

    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) actualizarKpis();
    });


    // ==========================================
    // CONFIGURACIÓN DE CHART.JS
    // ==========================================

    if (typeof Chart === 'undefined') {
        console.error('Chart.js no está cargado.');
        return;
    }

    const isDarkMode =
        document.documentElement.getAttribute('data-bs-theme') === 'dark' ||
        document.body.getAttribute('data-bs-theme') === 'dark';

    Chart.defaults.font.family = "'Inter', system-ui, sans-serif";
    Chart.defaults.color = isDarkMode ? '#8b949e' : '#64748b';
    Chart.defaults.font.size = 11;

    const gridColor = isDarkMode ? '#363740' : '#f1f5f9';
    const tooltipBg = isDarkMode ? '#1c1d21' : '#0f172a';


    // ==========================================
    // GRÁFICO DE VENTAS
    // ==========================================

    (function () {
        const canvas = document.getElementById('salesChart');
        if (!canvas) return;

        const ctx = canvas.getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 320);

        gradient.addColorStop(0, 'rgba(47, 129, 247, 0.25)');
        gradient.addColorStop(1, 'rgba(47, 129, 247, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: @json($chartVentasLabels),
                datasets: [{
                    label: 'Ventas',
                    data: @json($chartVentasData),
                    borderColor: '#2f81f7',
                    backgroundColor: gradient,
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 0,
                    pointHoverRadius: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: tooltipBg,
                        padding: 10,
                        cornerRadius: 8,
                        displayColors: false,
                        callbacks: {
                            label: ctx => '$' + ctx.parsed.y.toLocaleString('es-CL')
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: isDarkMode ? '#8b949e' : '#94a3b8'
                        }
                    },
                    y: {
                        grid: {
                            color: gridColor,
                            drawBorder: false
                        },
                        border: {
                            display: false
                        },
                        ticks: {
                            color: isDarkMode ? '#8b949e' : '#94a3b8'
                        }
                    }
                }
            }
        });
    })();


    // ==========================================
    // GRÁFICO DE STOCK
    // ==========================================

    (function () {
        const canvas = document.getElementById('stockChart');
        if (!canvas) return;

        const ctx = canvas.getContext('2d');

        const colores = [
            '#2ea043',
            '#38bdf8',
            '#2f81f7',
            '#58a6ff',
            '#da3633',
            '#bb8009'
        ];

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: @json($chartStockLabels),
                datasets: [{
                    data: @json($chartStockData),
                    backgroundColor: colores,
                    borderWidth: 3,
                    borderColor: isDarkMode ? '#232428' : '#fff',
                    hoverOffset: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 10,
                            padding: 10,
                            usePointStyle: true,
                            color: isDarkMode ? '#c9d1d9' : '#475569'
                        }
                    },
                    tooltip: {
                        backgroundColor: tooltipBg,
                        padding: 10,
                        cornerRadius: 8
                    }
                }
            }
        });
    })();


    // ==========================================
    // GRÁFICO DE PRODUCTOS MÁS VENDIDOS
    // ==========================================

    (function () {
        const canvas = document.getElementById('topProductsChart');
        if (!canvas) return;

        const ctx = canvas.getContext('2d');

        const labelsTop = @json($topProductosLabels);
        const dataTop = @json($topProductosData);

        if (labelsTop.length === 0) {
            const container = canvas.parentElement;

            container.innerHTML = `
                <div class="text-center text-muted d-flex align-items-center justify-content-center h-100"
                     style="font-size: 0.9rem;">
                    No hay ventas registradas este mes.
                </div>
            `;

            return;
        }

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labelsTop,
                datasets: [{
                    data: dataTop,
                    backgroundColor: '#2f81f7',
                    borderRadius: 6,
                    barThickness: 16
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: tooltipBg,
                        padding: 10,
                        cornerRadius: 8,
                        callbacks: {
                            label: function (context) {
                                return context.parsed.x + ' unidades vendidas';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: gridColor,
                            drawBorder: false
                        },
                        border: {
                            display: false
                        },
                        ticks: {
                            color: isDarkMode ? '#8b949e' : '#94a3b8',
                            precision: 0
                        }
                    },
                    y: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: isDarkMode ? '#c9d1d9' : '#475569'
                        }
                    }
                }
            }
        });
    })();

});
</script>

@endsection
