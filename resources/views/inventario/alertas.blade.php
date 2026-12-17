@extends('layouts.app')

@section('title', 'Alertas de stock')

@section('content')

@php
    use Illuminate\Support\Facades\Route;
    use Illuminate\Support\Str;

    // ───── Helpers ─────
    $normalizar = fn ($t) => Str::ascii(Str::lower($t ?? ''));
    $plata      = fn ($n) => '$' . number_format((float) $n, 0, ',', '.');
    // Devuelve la URL solo si la ruta existe (no rompe la vista si aún no la tienes)
    $url = fn (string $name, array $params = []) => Route::has($name) ? route($name, $params) : null;

    $urlCompras = $url('compras.create');
    $urlCanje   = fn ($lote) => $url('canjes.create', ['lote_id' => $lote->id]);
    $urlStock   = fn ($buscar) => $url('inventario.index', ['buscar' => $buscar]);

    // ───── Valores ─────
    $valorLote      = fn ($l) => (float) ($l->stock_comercial ?? 0) * (float) ($l->producto?->precio_base ?? 0);
    $valorVencido   = $vencidos->sum($valorLote);
    $valorPorVencer = $porVencer->sum($valorLote);

    // ───── Definición de pestañas ─────
    $tabs = [
        'critico'   => ['titulo' => 'Stock crítico', 'n' => $stockCritico->count(), 'color' => 'danger',  'icono' => 'bi-exclamation-octagon', 'sub' => 'Reponer ya'],
        'bajo'      => ['titulo' => 'Stock bajo',    'n' => $stockBajo->count(),    'color' => 'warning', 'icono' => 'bi-exclamation-circle',  'sub' => 'Planificar compra'],
        'porvencer' => ['titulo' => 'Por vencer',    'n' => $porVencer->count(),    'color' => 'info',    'icono' => 'bi-hourglass-split',     'sub' => $valorPorVencer > 0 ? $plata($valorPorVencer) . ' en riesgo' : "Próx. {$diasVencimiento} días"],
        'vencidos'  => ['titulo' => 'Vencidos',      'n' => $vencidos->count(),     'color' => 'dark',    'icono' => 'bi-x-octagon',           'sub' => $valorVencido > 0 ? $plata($valorVencido) . ' perdidos' : 'Retirar de venta'],
    ];

    $totalAlertas = collect($tabs)->sum('n');
    $tabInicial   = collect($tabs)->filter(fn ($t) => $t['n'] > 0)->keys()->first() ?? 'critico';

    // Pestañas de stock (misma estructura, distinto umbral)
    $stockTabs = [
        'critico' => ['items' => $stockCritico, 'campo' => 'stock_critico', 'umbral' => 'Umbral crítico', 'vacio' => 'Sin productos en stock crítico.'],
        'bajo'    => ['items' => $stockBajo,    'campo' => 'stock_minimo',  'umbral' => 'Umbral mínimo',  'vacio' => 'Sin productos con stock bajo.'],
    ];

    // Pestañas de lotes
    $loteTabs = [
        'porvencer' => ['items' => $porVencer, 'vacio' => "Sin lotes por vencer en los próximos {$diasVencimiento} días."],
        'vencidos'  => ['items' => $vencidos,  'vacio' => 'Sin lotes vencidos.'],
    ];

    // Estado de plazo de un lote
    $plazo = function ($lote) {
        $d = (int) now()->startOfDay()->diffInDays($lote->fecha_vencimiento->startOfDay(), false);
        if ($d < 0)       return [$d, 'dark',    'Vencido hace ' . abs($d) . ' ' . (abs($d) === 1 ? 'día' : 'días')];
        if ($d === 0)     return [$d, 'danger',  'Vence hoy'];
        if ($d <= 7)      return [$d, 'danger',  $d . ' ' . ($d === 1 ? 'día' : 'días')];
        if ($d <= 15)     return [$d, 'warning', $d . ' días'];
        return [$d, 'info', $d . ' días'];
    };

    // ───── Acciones sugeridas (panel "Para hacer hoy") ─────
    $acciones = [];
    if ($vencidos->count() > 0) {
        $acciones[] = ['color' => 'dark', 'icono' => 'bi-x-octagon',
            'texto' => "Hay {$vencidos->count()} " . ($vencidos->count() === 1 ? 'lote vencido' : 'lotes vencidos') . ($valorVencido > 0 ? " ({$plata($valorVencido)})" : '') . ': sácalos de la venta.',
            'tab' => 'vencidos', 'boton' => 'Ver vencidos'];
    }
    if ($stockCritico->count() > 0) {
        $acciones[] = ['color' => 'danger', 'icono' => 'bi-exclamation-octagon',
            'texto' => "{$stockCritico->count()} " . ($stockCritico->count() === 1 ? 'producto está' : 'productos están') . ' bajo el umbral crítico: genera la orden de compra.',
            'tab' => 'critico', 'boton' => 'Ver críticos'];
    }
    $urgentes = $porVencer->filter(fn ($l) => (int) now()->startOfDay()->diffInDays($l->fecha_vencimiento->startOfDay(), false) <= 7);
    if ($urgentes->count() > 0) {
        $acciones[] = ['color' => 'warning', 'icono' => 'bi-hourglass-split',
            'texto' => "{$urgentes->count()} " . ($urgentes->count() === 1 ? 'lote vence' : 'lotes vencen') . ' en 7 días o menos: evalúa enviarlos a canje.',
            'tab' => 'porvencer', 'boton' => 'Ver por vencer'];
    }
    $acciones = array_slice($acciones, 0, 3);
@endphp

<style>
        .al { --al-danger:var(--danger); --al-warning:var(--warning); --al-info:var(--info); --al-dark:var(--text-2); --al-ok:var(--success);
            --al-border:var(--border); --al-muted:var(--text-muted); --al-soft:var(--surface-2); }
    .al-eyebrow { font-size:.75rem; font-weight:600; letter-spacing:.08em; text-transform:uppercase; color:var(--al-muted); }
    .al-title   { font-size:1.6rem; font-weight:700; margin:0; }
    .al-sub     { color:var(--al-muted); margin:0; }

    /* Acciones del header */
    .al-ventana { display:flex; align-items:center; gap:.5rem; font-size:.85rem; color:var(--al-muted); }
    .al-ventana select { width:auto; }

    /* Panel "Para hacer hoy" */
    .al-hoy { border:1px solid var(--al-border); border-radius:14px; background:var(--surface); overflow:hidden; }
    .al-hoy-head { padding:.7rem 1rem; font-weight:600; font-size:.9rem; background:var(--al-soft); border-bottom:1px solid var(--al-border); }
    .al-hoy-item { display:flex; align-items:center; gap:.85rem; padding:.7rem 1rem; border-left:4px solid var(--c); }
    .al-hoy-item + .al-hoy-item { border-top:1px solid var(--al-border); }
    .al-hoy-item i.main { color:var(--c); font-size:1.2rem; }
    .al-hoy-item span.txt { flex:1; font-size:.92rem; }
    .al-c-danger{--c:var(--al-danger)} .al-c-warning{--c:var(--al-warning)} .al-c-info{--c:var(--al-info)} .al-c-dark{--c:var(--al-dark)}

    /* KPI tabs */
    .al-kpis { display:grid; grid-template-columns:repeat(auto-fit,minmax(210px,1fr)); gap:.9rem; }
    .al-kpi { position:relative; text-align:left; background:var(--surface); border:1px solid var(--al-border); border-radius:14px;
              padding:1rem 1.1rem; cursor:pointer; transition:.15s; overflow:hidden; }
    .al-kpi::before { content:""; position:absolute; inset:0 0 auto 0; height:4px; background:var(--c); }
    .al-kpi:hover:not(:disabled) { transform:translateY(-2px); box-shadow:0 6px 16px rgba(0,0,0,.07); }
    .al-kpi.is-active { border-color:var(--c); box-shadow:0 0 0 2px color-mix(in srgb, var(--c) 25%, transparent); }
    .al-kpi:disabled { opacity:.55; cursor:default; }
    .al-kpi-top { display:flex; justify-content:space-between; align-items:center; color:var(--al-muted); font-size:.85rem; font-weight:600; }
    .al-kpi-top i { color:var(--c); font-size:1.2rem; }
    .al-kpi-n { font-size:2.2rem; font-weight:700; line-height:1.1; margin:.35rem 0 .1rem; color:var(--text); }
    .al-kpi-sub { font-size:.8rem; color:var(--al-muted); }

    /* Contenedor principal */
    .al-card { border:1px solid var(--al-border); border-radius:14px; background:var(--surface); overflow:hidden; }
    .al-toolbar { display:flex; flex-wrap:wrap; gap:.75rem; align-items:center; justify-content:space-between;
                  padding:.85rem 1rem; border-bottom:1px solid var(--al-border); background:var(--al-soft); }
    .al-toolbar-left { display:flex; align-items:center; gap:.6rem; font-size:.9rem; }
    .al-count { background:var(--surface-3); color:var(--text-2); border-radius:999px; padding:.1rem .6rem; font-size:.78rem; font-weight:600; }
    .al-toolbar-right { display:flex; gap:.5rem; flex-wrap:wrap; align-items:center; }
    .al-search { position:relative; }
    .al-search i { position:absolute; left:.7rem; top:50%; transform:translateY(-50%); color:var(--al-muted); }
    .al-search input { padding-left:2.1rem; min-width:240px; }

    .al-table { margin:0; }
    .al-table thead th { font-size:.72rem; text-transform:uppercase; letter-spacing:.05em; color:var(--al-muted);
                         font-weight:600; background:var(--surface-2); border-bottom:1px solid var(--al-border); white-space:nowrap; }
    .al-table td { vertical-align:middle; }
    .al-table tbody tr:hover { background:var(--primary-soft); }
    .al-prod { font-weight:600; }
    .al-cod  { font-size:.78rem; color:var(--al-muted); }
    .al-stock-n { font-size:1.15rem; font-weight:700; }
    .al-bar { height:6px; border-radius:999px; background:var(--surface-3); overflow:hidden; min-width:110px; margin-top:.25rem; }
    .al-bar > div { height:100%; border-radius:999px; background:var(--c); }
    .al-sugerido { display:inline-block; background:var(--success-soft); color:var(--success); border-radius:8px; padding:.15rem .55rem; font-weight:600; font-size:.85rem; }
    .al-acciones { display:flex; gap:.35rem; justify-content:flex-end; flex-wrap:nowrap; }
    .al-acciones .btn { white-space:nowrap; }

    .al-panel[hidden] { display:none; }
    .al-empty { text-align:center; padding:3rem 1rem; color:var(--al-muted); }
    .al-empty i { font-size:2rem; color:var(--al-ok); }
    .al-ok { text-align:center; padding:3.5rem 1rem; border:1px solid var(--al-border); border-radius:14px; background:var(--surface); }
    .al-ok i { font-size:2.5rem; color:var(--al-ok); }

    .al-toast { position:fixed; bottom:1.5rem; left:50%; transform:translateX(-50%) translateY(20px); background:#111827; color:#fff;
                padding:.6rem 1.1rem; border-radius:10px; font-size:.9rem; opacity:0; pointer-events:none; transition:.25s; z-index:2000; }
    .al-toast.show { opacity:1; transform:translateX(-50%) translateY(0); }

    @media print {
        .al-no-print, .al-kpis, .al-hoy, .al-acciones, .al-search, .al-ventana, .btn { display:none !important; }
        .al-card, .al-table { border:none; }
        .al-panel[hidden] { display:none !important; }
    }
</style>

<div class="container-fluid px-0 al">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
        <div>
            <p class="al-eyebrow mb-1">Inventario</p>
            <h1 class="al-title">Alertas de stock</h1>
            <p class="al-sub">Qué reponer, qué vence pronto y qué hay que retirar de la venta.</p>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap al-no-print">
            <div class="al-ventana">
                <label for="ventana-dias" class="mb-0">Vencimiento a</label>
                <select id="ventana-dias" class="form-select form-select-sm"
                        onchange="window.location.href = '{{ route('inventario.alertas') }}?dias=' + this.value + (location.hash || '')">
                    @foreach ($diasPermitidos as $d)
                        <option value="{{ $d }}" @selected($d === $diasVencimiento)>{{ $d }} días</option>
                    @endforeach
                </select>
            </div>
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> Imprimir
            </button>
            <a href="{{ route('inventario.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Volver
            </a>
        </div>
    </div>

    @if ($totalAlertas === 0)
        <div class="al-ok">
            <i class="bi bi-check-circle"></i>
            <h2 class="h5 mt-3 mb-1">Todo en orden</h2>
            <p class="text-muted mb-0">Ningún producto bajo el umbral ni lotes por vencer en los próximos {{ $diasVencimiento }} días.</p>
        </div>
    @else

        {{-- PARA HACER HOY --}}
        @if (count($acciones))
            <div class="al-hoy mb-4 al-no-print">
                <div class="al-hoy-head"><i class="bi bi-lightning-charge me-1"></i> Para hacer hoy</div>
                @foreach ($acciones as $a)
                    <div class="al-hoy-item al-c-{{ $a['color'] }}">
                        <i class="bi {{ $a['icono'] }} main"></i>
                        <span class="txt">{{ $a['texto'] }}</span>
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-al-goto="{{ $a['tab'] }}">
                            {{ $a['boton'] }} <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- KPIs / PESTAÑAS --}}
        <div class="al-kpis mb-4" role="tablist">
            @foreach ($tabs as $id => $t)
                <button type="button" role="tab"
                        class="al-kpi al-c-{{ $t['color'] }}"
                        data-al-tab="{{ $id }}"
                        @disabled($t['n'] === 0)>
                    <div class="al-kpi-top"><span>{{ $t['titulo'] }}</span><i class="bi {{ $t['icono'] }}"></i></div>
                    <div class="al-kpi-n">{{ $t['n'] }}</div>
                    <div class="al-kpi-sub">{{ $t['n'] === 0 ? 'Sin alertas' : $t['sub'] }}</div>
                </button>
            @endforeach
        </div>

        {{-- CONTENIDO --}}
        <div class="al-card">
            <div class="al-toolbar">
                <div class="al-toolbar-left">
                    <strong id="al-titulo-tab">{{ $tabs[$tabInicial]['titulo'] }}</strong>
                    <span class="al-count" id="al-contador">0</span>
                </div>
                <div class="al-toolbar-right al-no-print">
                    <div class="al-search">
                        <i class="bi bi-search"></i>
                        <input type="search" id="al-filtro" class="form-control form-control-sm"
                               placeholder="Buscar producto, código o lote..." aria-label="Buscar en alertas">
                    </div>
                    <button type="button" class="btn btn-success btn-sm" id="al-copiar" hidden>
                        <i class="bi bi-clipboard-check me-1"></i> Copiar lista de pedido
                    </button>
                    @if ($urlCompras)
                        <a href="{{ $urlCompras }}" class="btn btn-primary btn-sm" id="al-comprar" hidden>
                            <i class="bi bi-cart-plus me-1"></i> Nueva orden de compra
                        </a>
                    @endif
                </div>
            </div>

            {{-- PESTAÑAS DE STOCK --}}
            @foreach ($stockTabs as $id => $cfg)
                @php $color = $tabs[$id]['color']; @endphp
                <div class="al-panel" data-al-panel="{{ $id }}" data-al-tipo="stock" hidden>
                    <div class="table-responsive">
                        <table class="table al-table">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Stock utilizable</th>
                                    <th>{{ $cfg['umbral'] }}</th>
                                    <th>Falta</th>
                                    <th>Reposición sugerida</th>
                                    <th class="text-end al-no-print">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cfg['items']->sortBy(fn ($p) => (int) $p->stock_utilizable / max(1, (int) $p->{$cfg['campo']})) as $p)
                                    @php
                                        $stock    = (int) $p->stock_utilizable;
                                        $limite   = (int) $p->{$cfg['campo']};
                                        $pct      = $limite > 0 ? min(100, round($stock / $limite * 100)) : 0;
                                        $falta    = max(0, $limite - $stock);
                                        // Heurística: reponer hasta el doble del mayor umbral (ajústala a tu criterio)
                                        $base     = max((int) $p->stock_minimo, (int) $p->stock_critico);
                                        $sugerido = max(0, $base * 2 - $stock);
                                    @endphp
                                    <tr data-buscar="{{ $normalizar($p->nombre . ' ' . $p->codigo_interno) }}"
                                        data-copiar="{{ $p->nombre }} ({{ $p->codigo_interno }}) — stock {{ $stock }} — pedir {{ $sugerido }} uds">
                                        <td>
                                            <div class="al-prod">{{ $p->nombre }}</div>
                                            <div class="al-cod">{{ $p->codigo_interno }}</div>
                                        </td>
                                        <td class="al-c-{{ $color }}">
                                            <span class="al-stock-n">{{ $stock }}</span>
                                            <div class="al-bar"><div style="width: {{ $pct }}%"></div></div>
                                        </td>
                                        <td>{{ $limite }}</td>
                                        <td>
                                            @if ($falta > 0)
                                                <span class="text-muted small">{{ $falta }} uds</span>
                                            @else
                                                <span class="text-muted small">—</span>
                                            @endif
                                        </td>
                                        <td><span class="al-sugerido">+{{ $sugerido }} uds</span></td>
                                        <td class="al-no-print">
                                            <div class="al-acciones">
                                                @if ($urlCompras)
                                                    <a href="{{ $urlCompras }}" class="btn btn-sm btn-outline-primary" title="Ir a nueva orden de compra">
                                                        <i class="bi bi-cart-plus"></i> Comprar
                                                    </a>
                                                @endif
                                                @if ($u = $urlStock($p->codigo_interno))
                                                    <a href="{{ $u }}" class="btn btn-sm btn-outline-secondary" title="Ver stock por ubicación y lote">
                                                        <i class="bi bi-boxes"></i> Ver stock
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                <tr class="al-noresult" hidden><td colspan="6" class="text-center text-muted py-4">Sin resultados para tu búsqueda.</td></tr>
                            </tbody>
                        </table>
                    </div>
                    @if ($cfg['items']->isEmpty())
                        <div class="al-empty"><i class="bi bi-check-circle"></i><p class="mt-2 mb-0">{{ $cfg['vacio'] }}</p></div>
                    @endif
                </div>
            @endforeach

            {{-- PESTAÑAS DE LOTES --}}
            @foreach ($loteTabs as $id => $cfg)
                <div class="al-panel" data-al-panel="{{ $id }}" data-al-tipo="lotes" hidden>
                    <div class="table-responsive">
                        <table class="table al-table">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Lote</th>
                                    <th>Vencimiento</th>
                                    <th>Plazo</th>
                                    <th>Stock comercial</th>
                                    <th>Valor</th>
                                    <th class="text-end al-no-print">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cfg['items']->sortBy('fecha_vencimiento') as $lote)
                                    @php
                                        [$dias, $clase, $texto] = $plazo($lote);
                                        $valor = $valorLote($lote);
                                        $urlC  = $id === 'porvencer' && $dias >= 0 ? $urlCanje($lote) : null;
                                    @endphp
                                    <tr data-buscar="{{ $normalizar(($lote->producto?->nombre ?? '') . ' ' . $lote->numero_lote) }}">
                                        <td class="al-prod">{{ $lote->producto?->nombre ?? '—' }}</td>
                                        <td class="font-monospace small">{{ $lote->numero_lote }}</td>
                                        <td>{{ $lote->fecha_vencimiento->format('d/m/Y') }}</td>
                                        <td><span class="badge text-bg-{{ $clase }}">{{ $texto }}</span></td>
                                        <td>{{ (int) $lote->stock_comercial }}</td>
                                        <td>{{ $valor > 0 ? $plata($valor) : '—' }}</td>
                                        <td class="al-no-print">
                                            <div class="al-acciones">
                                                @if ($urlC)
                                                    <a href="{{ $urlC }}" class="btn btn-sm btn-outline-primary" title="Crear solicitud de canje de este lote">
                                                        <i class="bi bi-arrow-left-right"></i> Canje
                                                    </a>
                                                @endif
                                                @if ($u = $urlStock($lote->numero_lote))
                                                    <a href="{{ $u }}" class="btn btn-sm btn-outline-secondary" title="Ver este lote en inventario">
                                                        <i class="bi bi-boxes"></i> {{ $id === 'vencidos' ? 'Retirar' : 'Ver' }}
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                <tr class="al-noresult" hidden><td colspan="7" class="text-center text-muted py-4">Sin resultados para tu búsqueda.</td></tr>
                            </tbody>
                        </table>
                    </div>
                    @if ($cfg['items']->isEmpty())
                        <div class="al-empty"><i class="bi bi-check-circle"></i><p class="mt-2 mb-0">{{ $cfg['vacio'] }}</p></div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>

<div class="al-toast" id="al-toast" role="status"></div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabs     = [...document.querySelectorAll('[data-al-tab]')];
    const panels   = [...document.querySelectorAll('[data-al-panel]')];
    if (!tabs.length) return;

    const filtro   = document.getElementById('al-filtro');
    const contador = document.getElementById('al-contador');
    const titulo   = document.getElementById('al-titulo-tab');
    const btnCopy  = document.getElementById('al-copiar');
    const btnComp  = document.getElementById('al-comprar');
    const toast    = document.getElementById('al-toast');

    const normalizar = t => (t || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim();
    const habilitada = id => tabs.some(t => t.dataset.alTab === id && !t.disabled);
    const panelActivo = () => panels.find(p => !p.hidden);

    function avisar(msg) {
        toast.textContent = msg;
        toast.classList.add('show');
        setTimeout(() => toast.classList.remove('show'), 2200);
    }

    function filtrar() {
        const panel = panelActivo();
        if (!panel) return;
        const q = normalizar(filtro.value);
        let visibles = 0;
        panel.querySelectorAll('tbody tr[data-buscar]').forEach(tr => {
            const ok = q === '' || (tr.dataset.buscar || '').includes(q);
            tr.classList.toggle('d-none', !ok);
            if (ok) visibles++;
        });
        const sinRes = panel.querySelector('.al-noresult');
        if (sinRes) sinRes.hidden = !(q !== '' && visibles === 0);
        contador.textContent = visibles;
    }

    function activar(id, actualizarHash = true) {
        if (!habilitada(id)) return;
        tabs.forEach(t => t.classList.toggle('is-active', t.dataset.alTab === id));
        panels.forEach(p => p.hidden = p.dataset.alPanel !== id);

        const tab = tabs.find(t => t.dataset.alTab === id);
        titulo.textContent = tab.querySelector('.al-kpi-top span').textContent;

        const esStock = panelActivo()?.dataset.alTipo === 'stock';
        if (btnCopy) btnCopy.hidden = !esStock;
        if (btnComp) btnComp.hidden = !esStock;

        filtro.value = '';
        filtrar();
        if (actualizarHash) history.replaceState(null, '', '#' + id);
    }

    tabs.forEach(t => t.addEventListener('click', () => activar(t.dataset.alTab)));
    document.querySelectorAll('[data-al-goto]').forEach(b => b.addEventListener('click', () => {
        activar(b.dataset.alGoto);
        document.querySelector('.al-card').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }));
    filtro.addEventListener('input', filtrar);

    // Copiar lista de pedido (solo filas visibles de la pestaña de stock activa)
    if (btnCopy) {
        btnCopy.addEventListener('click', async () => {
            const panel = panelActivo();
            const filas = [...panel.querySelectorAll('tbody tr[data-copiar]:not(.d-none)')].map(tr => '• ' + tr.dataset.copiar);
            if (!filas.length) return avisar('No hay productos para copiar');
            const cab = 'Pedido sugerido (' + new Date().toLocaleDateString('es-CL') + ')\n';
            const texto = cab + filas.join('\n');
            try {
                await navigator.clipboard.writeText(texto);
            } catch (e) {
                const ta = document.createElement('textarea');
                ta.value = texto; document.body.appendChild(ta); ta.select();
                document.execCommand('copy'); ta.remove();
            }
            avisar(filas.length + ' producto' + (filas.length === 1 ? '' : 's') + ' copiado' + (filas.length === 1 ? '' : 's'));
        });
    }

    // Pestaña inicial: la del hash si es válida, si no la primera con alertas
    const hash = location.hash.replace('#', '');
    activar(habilitada(hash) ? hash : @json($tabInicial), false);
});
</script>
@endsection