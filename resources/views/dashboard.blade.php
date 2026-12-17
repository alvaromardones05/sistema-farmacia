@extends('layouts.app')
@section('title', 'Dashboard')
@push('styles')
<style>
:root {
    --dash-radius: 14px;
    --dash-gap: 1.25rem;
    --dash-shadow: 0 2px 8px rgba(15, 23, 42, .04);
    --violet: #7c3aed;
    --violet-soft: #f3e8ff;
}   


[data-bs-theme="dark"] {
    --violet: #a371f7;
    --violet-soft: rgba(163, 113, 247, .18);
}

.app {
    width: 100%;
    max-width: 1480px;
    margin: 0 auto;
}

.page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.page-header h1 {
    margin: 0;
    color: var(--text);
    font-size: 1.55rem;
    font-weight: 800;
    letter-spacing: -.025em;
}

.header-actions {
    display: flex;
    align-items: center;
    gap: .5rem;
}

/* KPI */

.kpi-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(205px, 1fr));
    gap: 1rem;
    margin-bottom: var(--dash-gap);
}

.kpi {
    --kpi: var(--primary);
    --kpi-soft: var(--primary-soft);

    display: flex;
    min-width: 0;
    flex-direction: column;
    gap: .4rem;
    padding: 1.1rem;
    color: inherit;
    text-decoration: none;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--dash-radius);
    box-shadow: var(--dash-shadow);
    transition: border-color .15s ease, transform .15s ease, box-shadow .15s ease;
}

.kpi:hover {
    color: inherit;
    border-color: var(--border-2);
    box-shadow: 0 5px 14px rgba(15, 23, 42, .07);
    transform: translateY(-2px);
}

.kpi-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: .5rem;
}

.kpi-label {
    color: var(--kpi);
    font-size: .7rem;
    font-weight: 800;
    letter-spacing: .055em;
    text-transform: uppercase;
}

.kpi-icon {
    display: flex;
    width: 34px;
    height: 34px;
    flex-shrink: 0;
    align-items: center;
    justify-content: center;
    color: var(--kpi);
    background: var(--kpi-soft);
    border-radius: 9px;
    font-size: 1rem;
}

.kpi-value {
    display: flex;
    align-items: baseline;
    gap: .3rem;
    color: var(--kpi);
    font-size: 1.75rem;
    font-weight: 800;
    line-height: 1.2;
    letter-spacing: -.035em;
    white-space: nowrap;
    font-variant-numeric: tabular-nums;
}

.kpi-value small {
    color: var(--text-muted);
    font-size: .72rem;
    font-weight: 500;
    letter-spacing: 0;
}

.kpi-value span {
    transition: color .3s ease;
}

.kpi-value.updated span {
    color: var(--kpi) !important;
}

.kpi > span:last-child {
    color: var(--text-muted);
    font-size: .75rem;
}

.kpi:has(.bi-cash-coin) {
    --kpi: var(--success);
    --kpi-soft: var(--success-soft);
}

.kpi:has(.bi-graph-up-arrow) {
    --kpi: var(--primary);
    --kpi-soft: var(--primary-soft);
}

.kpi:has(.bi-exclamation-triangle) {
    --kpi: var(--danger);
    --kpi-soft: var(--danger-soft);
}

.kpi:has(.bi-calendar-x) {
    --kpi: var(--warning);
    --kpi-soft: var(--warning-soft);
}

.kpi:has(.bi-clipboard-check) {
    --kpi: var(--info);
    --kpi-soft: var(--info-soft);
}

.kpi:has(.bi-file-medical) {
    --kpi: var(--violet);
    --kpi-soft: var(--violet-soft);
}

.kpi:has(.bi-arrow-repeat) {
    --kpi: var(--accent);
    --kpi-soft: var(--accent-light);
}

/* DISTRIBUCIÓN DEL DASHBOARD */

.dashboard-grid {
    display: grid;
    gap: var(--dash-gap);
    margin-bottom: var(--dash-gap);
    align-items: start;
}

.dashboard-grid-main {
    grid-template-columns: minmax(0, 1.8fr) minmax(320px, 1fr);
}

.dashboard-grid-charts {
    grid-template-columns: repeat(2, minmax(0, 1fr));
}

.dashboard-grid-bottom {
    grid-template-columns: minmax(0, 1fr);
}

/* TARJETAS */

.card {
    min-width: 0;
    overflow: hidden;
    position: relative;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--dash-radius);
    box-shadow: var(--dash-shadow);
}

.card-header {
    display: flex;
    min-height: 54px;
    align-items: center;
    justify-content: space-between;
    gap: .75rem;
    padding: .85rem 1.1rem;
    background: var(--surface);
    border-bottom: 1px solid var(--border);
}

.card-header h3 {
    display: flex;
    align-items: center;
    gap: .6rem;
    margin: 0;
    color: var(--text);
    font-size: .9rem;
    font-weight: 750;
}

.card-header h3 i {
    display: inline-flex;
    width: 30px;
    height: 30px;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    background: var(--surface-2);
    border-radius: 9px;
    font-size: .95rem;
}

.card-body {
    padding: 1rem 1.1rem;
}

.card:has(.bi-graph-up) .card-header h3 i {
    color: var(--primary);
    background: var(--primary-soft);
}

.card:has(.bi-pie-chart) .card-header h3 i {
    color: var(--info);
    background: var(--info-soft);
}

.card:has(.bi-bar-chart) .card-header h3 i {
    color: var(--success);
    background: var(--success-soft);
}

.card:has(.bi-clock-history) .card-header h3 i {
    color: var(--info);
    background: var(--info-soft);
}

.card:has(.bi-calendar-x) .card-header h3 i {
    color: var(--warning);
    background: var(--warning-soft);
}

.card:has(.bi-bell) .card-header h3 i {
    color: var(--danger);
    background: var(--danger-soft);
}

/* GRÁFICOS */

.chart-container {
    position: relative;
    height: 260px;
    width: 100%;
}

.chart-container.tall {
    height: 310px;
}

.chart-container.short {
    height: 250px;
}

.chart-container.top-products {
    height: 285px;
}

.chart-container canvas {
    display: block !important;
    width: 100% !important;
    height: 100% !important;
}

/* ACTIVIDAD RECIENTE */

.timeline {
    display: flex;
    flex-direction: column;
    gap: 1.15rem;
    max-height: 310px;
    overflow-y: auto;
    padding: 1.2rem;
}

.tl-item {
    position: relative;
    display: flex;
    gap: .8rem;
    min-width: 0;
}

.tl-item:not(:last-child)::before {
    position: absolute;
    top: 34px;
    bottom: -20px;
    left: 15px;
    width: 2px;
    background: var(--border);
    content: '';
}

.tl-dot {
    position: relative;
    z-index: 1;
    display: flex;
    width: 32px;
    height: 32px;
    flex-shrink: 0;
    align-items: center;
    justify-content: center;
    background: var(--surface-2);
    border: 1px solid var(--border);
    border-radius: 50%;
    font-size: .8rem;
}

.tl-dot.exit {
    color: var(--warning);
    background: var(--warning-soft);
    border-color: var(--warning);
}

.tl-dot.transfer {
    color: var(--info);
    background: var(--info-soft);
    border-color: var(--info);
}

.tl-dot.entry {
    color: var(--success);
    background: var(--success-soft);
    border-color: var(--success);
}

.tl-body {
    min-width: 0;
    flex: 1;
    padding-top: .1rem;
}

.tl-text {
    margin: 0 0 .25rem;
    color: var(--text);
    font-size: .82rem;
    line-height: 1.45;
}

.tl-meta {
    color: var(--text-muted);
    font-size: .72rem;
}

/* TABLA DE VENCIMIENTOS */

.table-responsive {
    width: 100%;
    overflow-x: auto;
}

table.simple-table {
    width: 100%;
    border-collapse: collapse;
}

.simple-table thead th {
    padding: .8rem 1rem;
    color: var(--text-muted);
    background: var(--surface-2);
    border-bottom: 1px solid var(--border);
    font-size: .68rem;
    font-weight: 800;
    letter-spacing: .055em;
    text-align: left;
    text-transform: uppercase;
    white-space: nowrap;
}

.simple-table tbody td {
    padding: .85rem 1rem;
    color: var(--text);
    border-bottom: 1px solid var(--border);
    font-size: .8rem;
}

.simple-table tbody tr:last-child td {
    border-bottom: 0;
}

.simple-table tbody tr:hover {
    background: var(--surface-2);
}

.venc-badge {
    display: inline-flex;
    align-items: center;
    gap: .3rem;
    padding: .3rem .55rem;
    border-radius: 6px;
    font-size: .7rem;
    font-weight: 750;
    white-space: nowrap;
}

.venc-badge.urgent {
    color: var(--danger);
    background: var(--danger-soft);
}

.venc-badge.warn {
    color: var(--warning);
    background: var(--warning-soft);
}

.venc-badge.ok {
    color: var(--success);
    background: var(--success-soft);
}

/* ALERTAS */

.alerts-list {
    display: flex;
    flex-direction: column;
    gap: .75rem;
    padding: 1rem;
}

.alert-item {
    display: flex;
    align-items: flex-start;
    gap: .7rem;
    padding: .85rem;
    border: 1px solid transparent;
    border-left-width: 3px;
    border-radius: 9px;
    font-size: .78rem;
    line-height: 1.45;
}

.alert-item strong {
    display: block;
    margin-bottom: .15rem;
    font-weight: 750;
}

.alert-item.danger {
    color: var(--danger);
    background: var(--danger-soft);
    border-left-color: var(--danger);
}

.alert-item.warning {
    color: var(--warning);
    background: var(--warning-soft);
    border-left-color: var(--warning);
}

[data-bs-theme="dark"] .alert-item {
    color: var(--text);
}

.btn-link-sm {
    padding: 0;
    color: var(--primary);
    background: transparent;
    border: 0;
    font-size: .78rem;
    font-weight: 700;
    text-decoration: none;
}

.btn-link-sm:hover {
    color: var(--accent);
}

/* MODO OSCURO */

[data-bs-theme="dark"] .kpi {
    background: color-mix(in srgb, var(--kpi-soft) 25%, var(--surface));
}

[data-bs-theme="dark"] .tl-dot {
    background: var(--surface-2);
}

/* RESPONSIVE */

@media (max-width: 1100px) {
    .dashboard-grid-main,
    .dashboard-grid-bottom {
        grid-template-columns: minmax(0, 1fr);
    }
}

@media (max-width: 760px) {
    .dashboard-grid-charts {
        grid-template-columns: minmax(0, 1fr);
    }

    .kpi-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .chart-container.tall {
        height: 260px;
    }
}

@media (max-width: 480px) {
    .kpi-grid {
        grid-template-columns: minmax(0, 1fr);
    }

    .page-header h1 {
        font-size: 1.3rem;
    }

    .card-header {
        padding: .8rem .9rem;
    }

    .card-body {
        padding: .85rem;
    }
}
</style>
@endpush


@section('content')
<div class="app">

    {{-- ENCABEZADO --}}
    <header class="page-header">
        <div>
            <h1>Resumen general</h1>
        </div>

        <div class="header-actions">
            @role('Administrador')
                <a href="{{ route('usuarios.index') }}"
                   class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-people me-1"></i>
                    Gestionar usuarios
                </a>
            @endrole
        </div>
    </header>

    @if ($esBodeguero)

        {{-- RESUMEN BODEGUERO --}}
        <div class="kpi-grid">
            <a class="kpi" href="{{ route('compras.recepciones.index') }}">
                <div class="kpi-head">
                    <span class="kpi-label">Recepciones pendientes</span>
                    <div class="kpi-icon">
                        <i class="bi bi-box-arrow-in-down"></i>
                    </div>
                </div>

                <div class="kpi-value">
                    <span data-kpi="recepciones_pendientes">
                        {{ $metricas['recepciones_pendientes'] }}
                    </span>
                    <small>pendientes</small>
                </div>

                <span>Registradas por ti y pendientes de revisión</span>
            </a>
        </div>

    @else

        {{-- 1. INDICADORES PRINCIPALES --}}
        <section class="kpi-grid">

            @if ($puedeVerVentas)
                <a class="kpi"
                   href="{{ $puedeAccederVentas ? route('ventas.index') : '#' }}">
                    <div class="kpi-head">
                        <span class="kpi-label">Ventas hoy</span>
                        <div class="kpi-icon">
                            <i class="bi bi-cash-coin"></i>
                        </div>
                    </div>

                    <div class="kpi-value">
                        $<span data-kpi="total_ventas" data-money>
                            {{ number_format($metricas['total_ventas'], 0, ',', '.') }}
                        </span>
                    </div>

                    <span>
                        <span data-kpi="cantidad_ventas">
                            {{ $metricas['cantidad_ventas'] }}
                        </span>
                        ventas completadas
                    </span>
                </a>

            @endif

            @if ($puedeVerInventario)
                <a class="kpi" href="{{ route('inventario.alertas') }}">
                    <div class="kpi-head">
                        <span class="kpi-label">Stock crítico</span>
                        <div class="kpi-icon">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>
                    </div>

                    <div class="kpi-value">
                        <span data-kpi="stock_critico">
                            {{ $metricas['stock_critico'] }}
                        </span>
                        <small>productos</small>
                    </div>

                    <span>Requieren reposición</span>
                </a>

                <a class="kpi"
                   href="{{ route('inventario.proximos-vencer', ['dias' => 30]) }}">
                    <div class="kpi-head">
                        <span class="kpi-label">Próximos a vencer</span>
                        <div class="kpi-icon">
                            <i class="bi bi-calendar-x"></i>
                        </div>
                    </div>

                    <div class="kpi-value">
                        <span data-kpi="lotes_por_vencer">
                            {{ $metricas['lotes_por_vencer'] }}
                        </span>
                        <small>lotes</small>
                    </div>

                    <span>En los próximos 30 días</span>
                </a>
            @endif

            @if ($puedeRevisarDescuadres)
                <a class="kpi" href="{{ route('descuadres-controlados.index') }}">
                    <div class="kpi-head">
                        <span class="kpi-label">Descuadres</span>
                        <div class="kpi-icon">
                            <i class="bi bi-clipboard-check"></i>
                        </div>
                    </div>

                    <div class="kpi-value">
                        <span data-kpi="descuadres_pendientes">
                            {{ $metricas['descuadres_pendientes'] }}
                        </span>
                        <small>pendientes</small>
                    </div>

                    <span>Requieren revisión</span>
                </a>
            @endif

            @role('Químico Farmacéutico')
                <a class="kpi" href="{{ route('recetas.index') }}">
                    <div class="kpi-head">
                        <span class="kpi-label">Recetas pendientes</span>
                        <div class="kpi-icon">
                            <i class="bi bi-file-medical"></i>
                        </div>
                    </div>

                    <div class="kpi-value">
                        <span data-kpi="recetas_pendientes">
                            {{ $metricas['recetas_pendientes'] ?? 0 }}
                        </span>
                        <small>controlados</small>
                    </div>

                    <span>Requieren aprobación</span>
                </a>
            @endrole

            @if ($puedeVerCanjes)
                <a class="kpi"
                   href="{{ route('inventario.canjes.index', ['estado' => $esQuimico ? 'pendiente' : 'activos']) }}">
                    <div class="kpi-head">
                        <span class="kpi-label">
                            {{ $esQuimico ? 'Canjes por autorizar' : 'Canjes en curso' }}
                        </span>
                        <div class="kpi-icon">
                            <i class="bi bi-arrow-repeat"></i>
                        </div>
                    </div>

                    <div class="kpi-value">
                        <span data-kpi="canjes">{{ $metricas['canjes'] }}</span>
                        <small>{{ $esQuimico ? 'solicitudes' : 'canjes' }}</small>
                    </div>

                    <span>
                        {{ $esQuimico ? 'Esperan tu autorización' : 'Con pasos por completar' }}
                    </span>
                </a>
            @endif

        </section>

        {{-- 2. VENTAS Y ACTIVIDAD RECIENTE --}}
        <section class="dashboard-grid dashboard-grid-main">

            @if ($puedeVerVentas)
                <div class="card">
                    <div class="card-header">
                        <h3>
                            <i class="bi bi-graph-up"></i>
                            Ventas últimos 14 días
                        </h3>
                    </div>

                    <div class="card-body">
                        <div class="chart-container tall">
                            <canvas id="salesChart"></canvas>
                        </div>
                    </div>
                </div>
            @endif

            <aside class="card">
                <div class="card-header">
                    <h3>
                        <i class="bi bi-clock-history"></i>
                        Actividad reciente
                    </h3>
                </div>

                <div class="timeline">
                    @forelse ($actividadesRecientes as $actividad)
                        @php
                            $tipoActividad = $actividad['tipo'];
                            $claseDot = match ($tipoActividad) {
                                'venta', 'salida', 'movimiento' => 'exit',
                                'entrada' => 'entry',
                                default => 'transfer',
                            };
                            $icono = match ($tipoActividad) {
                                'venta' => 'bi-cart-check',
                                'entrada' => 'bi-box-arrow-in-down',
                                'salida' => 'bi-box-arrow-up',
                                'movimiento' => 'bi-arrow-left-right',
                                default => 'bi-clock-history',
                            };
                        @endphp

                        <div class="tl-item">
                            <div class="tl-dot {{ $claseDot }}">
                                <i class="bi {{ $icono }}"></i>
                            </div>

                            <div class="tl-body">
                                <p class="tl-text">
                                    <strong>{{ $actividad['titulo'] }}</strong>
                                    · {{ $actividad['detalle'] }}
                                </p>
                                <div class="tl-meta">
                                    por {{ $actividad['usuario'] }} · {{ $actividad['fecha']->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-4">
                            No hay actividad reciente registrada.
                        </div>
                    @endforelse
                </div>
            </aside>

        </section>

        {{-- 3. DISTRIBUCIÓN DE STOCK Y PRODUCTOS --}}
        <section class="dashboard-grid dashboard-grid-charts">

            @if ($puedeVerInventario)
                <div class="card">
                    <div class="card-header">
                        <h3>
                            <i class="bi bi-pie-chart"></i>
                            Distribución de stock
                        </h3>
                    </div>

                    <div class="card-body">
                        <div class="chart-container short">
                            <canvas id="stockChart"></canvas>
                        </div>
                    </div>
                </div>
            @endif

            @if ($puedeVerVentas)
                <div class="card">
                    <div class="card-header">
                        <h3>
                            <i class="bi bi-bar-chart"></i>
                            Top productos del mes
                        </h3>
                    </div>

                    <div class="card-body">
                        <div class="chart-container top-products">
                            <canvas id="topProductsChart"></canvas>
                        </div>
                    </div>
                </div>
            @endif

        </section>

        {{-- 4. VENCIMIENTOS Y ALERTAS --}}
        @if ($puedeVerInventario)
            <section class="dashboard-grid dashboard-grid-bottom">

                <div class="card">
                    <div class="card-header">
                        <h3>
                            <i class="bi bi-calendar-x"></i>
                            Próximos vencimientos
                        </h3>

                        <a href="{{ route('inventario.proximos-vencer') }}"
                           class="btn-link-sm">
                            Ver todos
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="simple-table">
                            <thead>
                                <tr>
                                    <th>Lote / Serie</th>
                                    <th>Producto</th>
                                    <th class="text-end">Stock comercial</th>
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
                                        <td>
                                            <strong style="font-family: monospace;">
                                                {{ $lote->numero_lote }}
                                            </strong>
                                        </td>

                                        <td>
                                            {{ $lote->producto?->nombre ?? 'Desconocido' }}
                                        </td>

                                        <td class="text-end">
                                            {{ (int) $lote->stock_comercial }} uds
                                        </td>

                                        <td>
                                            <span class="venc-badge {{ $badgeClass }}">
                                                <i class="bi {{ $badgeIcon }}"></i>

                                                {{ $dias < 0 ? 'Vencido' : ($dias === 0 ? 'Vence hoy' : $dias . ' días') }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4"
                                            class="text-center text-muted py-4">
                                            No hay lotes próximos a vencer.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </section>
        @endif

    @endif

</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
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

        const coloresProductos = [
            ['#2563eb', '#38bdf8'],
            ['#0891b2', '#2dd4bf'],
            ['#059669', '#34d399'],
            ['#d97706', '#fbbf24'],
            ['#db4b3f', '#fb923c']
        ];

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labelsTop,
                datasets: [{
                    data: dataTop,
                    backgroundColor: context => {
                        const [inicio, fin] = coloresProductos[context.dataIndex % coloresProductos.length];
                        const gradient = context.chart.ctx.createLinearGradient(0, 0, context.chart.width, 0);
                        gradient.addColorStop(0, inicio);
                        gradient.addColorStop(1, fin);
                        return gradient;
                    },
                    borderRadius: 8,
                    borderSkipped: false,
                    barThickness: 22,
                    maxBarThickness: 26
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: { right: 30 }
                },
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
                        beginAtZero: true,
                        suggestedMax: Math.max(...dataTop, 1) * 1.22,
                        grid: {
                            color: gridColor,
                            drawBorder: false,
                            drawTicks: false
                        },
                        border: {
                            display: false
                        },
                        ticks: {
                            color: isDarkMode ? '#8b949e' : '#94a3b8',
                            precision: 0,
                            padding: 8
                        }
                    },
                    y: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: isDarkMode ? '#c9d1d9' : '#475569',
                            padding: 8
                        }
                    }
                },
                animation: {
                    duration: 650,
                    easing: 'easeOutQuart'
                }
            },
            plugins: [{
                id: 'topProductsValueLabels',
                afterDatasetsDraw(chart) {
                    const { ctx } = chart;
                    const bars = chart.getDatasetMeta(0).data;
                    ctx.save();
                    ctx.font = '600 11px Inter, system-ui, sans-serif';
                    ctx.fillStyle = isDarkMode ? '#c9d1d9' : '#475569';
                    ctx.textAlign = 'left';
                    ctx.textBaseline = 'middle';

                    bars.forEach((bar, index) => {
                        ctx.fillText(String(dataTop[index]), bar.x + 8, bar.y);
                    });

                    ctx.restore();
                }
            }]
        });
    })();

});
</script>

@endsection
