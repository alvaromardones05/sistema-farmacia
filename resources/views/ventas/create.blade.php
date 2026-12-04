@extends('layouts.app')

@section('title', 'Nueva venta')

@section('content')


<style>
    /* ================= ESTILOS EXACTOS DEL POS ================= */
    :root {
        --bg: var(--page-bg, #f4f6fa);
        --pos-surface: var(--surface, #fff);
        --pos-border: var(--border, #e5e9f0);
        --pos-border-strong: var(--border-2, #d3dae5);
        --pos-text: var(--text, #0f172a);
        --pos-text-muted: var(--text-muted, #64748b);
        --pos-text-soft: var(--text-soft, #94a3b8);
        --pos-primary: var(--primary, #4f46e5);
        --pos-primary-soft: var(--primary-soft, #eef2ff);
        --pos-primary-hover: var(--primary-hover, #4338ca);
        --pos-success: var(--success, #059669);
        --pos-success-soft: var(--success-soft, #ecfdf5);
        --pos-warning: var(--warning, #d97706);
        --pos-warning-soft: var(--warning-soft, #fffbeb);
        --pos-danger: var(--danger, #dc2626);
        --pos-danger-soft: var(--danger-soft, #fef2f2);

        --radius-sm: 10px;
        --radius: 14px;
        --radius-lg: 18px;
        --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.08);
        --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    /* 1. FIJAMOS LA ALTURA DEL CONTENEDOR PRINCIPAL PARA QUE NO SE ESTIRE */
    /* Superficies */
    background: var(--surface);
    color: var(--text);
    border-color: var(--border);

    /* Textos secundarios */
    color: var(--text-muted);

    /* Elementos principales */
    background: var(--primary);
    color: var(--text);

    /* Estados */
    background: var(--success-soft);
    color: var(--success);

    .products-panel,
    .cart-panel,
    .card-pos {
        min-width: 0;
        background: var(--surface);
        color: var(--text);
        border: 1px solid var(--border);
        border-radius: 12px;
    }

    .pos-layout {
        display: grid;
        grid-template-columns: 1fr 460px;
        gap: 1.5rem;
        flex: 1;
        height: 100%;
        overflow: hidden;
    }
    .left-col { display: flex; flex-direction: column; gap: 1.5rem; height: 100%; overflow: hidden; }
    .right-col { display: flex; flex-direction: column; gap: 1.25rem; height: 100%; }

    /* Paneles Izquierda */
    .products-panel {
        flex: 1;
        min-height: 0; /* Crucial para que flexbox permita el scroll interno */
        display: flex;
        flex-direction: column;
        background: var(--surface);
        border-radius: var(--radius-lg);
        border: 1px solid var(--border);
        box-shadow: var(--shadow-sm);
        overflow: hidden;
    }
    .search-area { padding: 1.25rem 1.25rem 0.75rem; border-bottom: 1px solid var(--border); display: flex; flex-direction: column; gap: 1rem; }
    .search-bar { position: relative; }
    .search-bar i { position: absolute; left: 1.25rem; top: 50%; transform: translateY(-50%); color: var(--text-muted); font-size: 1.3rem; }
    .search-bar input { width: 100%; padding: 1rem 1rem 1rem 3.25rem; font-size: 1.05rem; border: 1.5px solid var(--border-strong); border-radius: var(--radius); background: var(--bg); transition: all 0.15s; font-family: inherit; font-weight: 500; }
    .search-bar input:focus { outline: none; border-color: var(--primary); background: var(--surface); box-shadow: 0 0 0 4px var(--primary-soft); }

    /* 2. LISTA DE PRODUCTOS CON SCROLL INTERNO */
    .product-list {
        flex: 1;
        overflow-y: auto; /* Aquí está la magia: scrollea solo esta caja */
        padding-bottom: 1rem;
    }
    /* Opcional: Estilo para la barra de scroll */
    .product-list::-webkit-scrollbar { width: 6px; }
    .product-list::-webkit-scrollbar-track { background: transparent; }
    .product-list::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }

    .product-row { display: flex; align-items: center; padding: 1rem 1.25rem; border-bottom: 1px solid var(--border); cursor: pointer; transition: background 0.15s; }
    .product-row:hover { background: var(--bg); }
    .prod-main { flex: 1; display: flex; align-items: center; gap: 1rem; }
    .prod-name { font-weight: 600; font-size: 1.05rem; color: var(--text); }
    .prod-badge { font-size: 0.65rem; padding: 0.15rem 0.4rem; border-radius: 4px; background: var(--warning-soft); color: var(--warning); font-weight: 700; margin-left: 0.5rem; }
    .prod-meta { font-size: 0.85rem; color: var(--text-muted); font-family: monospace; width: 100px; }
    .prod-price-col { text-align: right; margin-right: 1.5rem; min-width: 100px; }
    .prod-price { font-weight: 700; font-size: 1.15rem; }
    .prod-stock { font-size: 0.8rem; color: var(--text-muted); margin-top: 0.2rem;}
    .prod-stock.low { color: var(--danger); font-weight: 600; }
    .btn-add-row { width: 42px; height: 42px; border-radius: 10px; background: var(--primary-soft); color: var(--primary); border: none; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; cursor: pointer; transition: all 0.15s; flex-shrink: 0; }
    .product-row:hover .btn-add-row { background: var(--primary); color: white; transform: scale(1.05); }

    /* Carrito */
    .cart-panel { flex: 0 0 320px; background: var(--surface); border-radius: var(--radius-lg); border: 1px solid var(--border); box-shadow: var(--shadow-sm); display: flex; flex-direction: column; overflow: hidden; }
    .cart-header { padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; background: var(--bg); }
    .cart-header h3 { margin: 0; font-size: 1.1rem; font-weight: 700; display: flex; align-items: center; gap: 0.5rem; color: var(--text); }
    .cart-items { flex: 1; overflow-y: auto; padding: 0 1.5rem; }
    .cart-row { display: flex; justify-content: space-between; align-items: center; padding: 1rem 0; border-bottom: 1px dashed var(--border-strong); }
    .ci-info { flex: 1; }
    .ci-name { font-weight: 600; font-size: 1rem; }
    .ci-price { font-size: 0.85rem; color: var(--text-muted); margin-top: 0.15rem; }
    .ci-controls { display: flex; align-items: center; gap: 0.75rem; }
    .qty-btn { width: 32px; height: 32px; border-radius: 8px; border: 1px solid var(--border-strong); background: var(--surface); color: var(--text-muted); display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.15s; font-size: 1rem; }
    .qty-btn:hover { border-color: var(--primary); color: var(--primary); background: var(--primary-soft); }
    .ci-qty { font-weight: 700; font-size: 1rem; width: 24px; text-align: center; }
    .ci-total { font-weight: 700; font-size: 1.1rem; width: 90px; text-align: right; }
    .btn-del { background: transparent; border: none; color: var(--text-soft); cursor: pointer; font-size: 1.3rem; margin-left: 0.75rem; transition: color 0.15s;}
    .btn-del:hover { color: var(--danger); }
    .empty-cart { display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; color: var(--text-muted); gap: 0.5rem; }
    .empty-cart i { font-size: 2.5rem; opacity: 0.4; }

    /* Paneles Derecha */
    .card-pos { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-lg); padding: 1.5rem; box-shadow: var(--shadow-sm); }
    .client-box { display: flex; align-items: center; gap: 1rem; }
    .client-avatar { width: 50px; height: 50px; border-radius: 12px; background: var(--primary-soft); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0; }
    .client-info { flex: 1; }
    .client-name { font-weight: 700; font-size: 1.15rem; margin-bottom: 0.1rem; }
    .client-meta { font-size: 0.85rem; color: var(--text-muted); }
    .client-conv { display: inline-flex; align-items: center; gap: 0.3rem; background: var(--success-soft); color: var(--success); padding: 0.2rem 0.5rem; border-radius: 4px; font-size: 0.75rem; font-weight: 700; margin-top: 0.3rem; }
    .btn-text { background: transparent; border: none; color: var(--primary); font-size: 0.95rem; font-weight: 600; cursor: pointer; padding: 0; }
    .btn-text:hover { text-decoration: underline; }

    .prescription-box { display: flex; align-items: center; gap: 1rem; }
    .prescription-icon { width: 50px; height: 50px; border-radius: 12px; background: var(--bg); border: 1px solid var(--border-strong); color: var(--text-muted); display: flex; align-items: center; justify-content: center; font-size: 1.4rem; flex-shrink: 0; transition: all 0.3s; }
    .prescription-info { flex: 1; }
    .prescription-title { font-size: 1.05rem; font-weight: 600; margin-bottom: 0.1rem; }
    .prescription-desc { font-size: 0.85rem; color: var(--text-muted); transition: color 0.3s; }

    .checkout-panel { margin-top: auto; display: flex; flex-direction: column; padding: 1.5rem; }
    .totals-row { display: flex; justify-content: space-between; margin-bottom: 0.5rem; font-size: 1.05rem; color: var(--text-muted); font-weight: 500; }
    .totals-row.total { margin-top: 0.5rem; padding-top: 1.25rem; border-top: 2px solid var(--border-strong); font-size: 2.2rem; font-weight: 800; color: var(--text); margin-bottom: 1.5rem; }
    .payment-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 1.5rem; }
    .payment-btn { padding: 0.85rem; border: 1.5px solid var(--border); background: var(--surface); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; gap: 0.5rem; cursor: pointer; transition: all 0.15s; font-size: 0.95rem; font-weight: 600; color: var(--text-muted); font-family: inherit; }
    .payment-btn i { font-size: 1.2rem; }
    .payment-btn:hover { border-color: var(--primary); color: var(--primary); }
    .payment-btn.active { border-color: var(--primary); background: var(--primary-soft); color: var(--primary); font-weight: 700; }
    .btn-checkout { width: 100%; padding: 1.25rem; background: var(--primary); color: white; border: none; border-radius: var(--radius); font-size: 1.15rem; font-weight: 700; cursor: pointer; display: flex; justify-content: center; align-items: center; gap: 0.75rem; transition: all 0.15s; font-family: inherit; box-shadow: 0 4px 12px rgba(79,70,229,0.3); }
    .btn-checkout:hover:not(:disabled) { background: var(--primary-hover); transform: translateY(-2px); box-shadow: 0 6px 16px rgba(79,70,229,0.4); }
    .btn-checkout:disabled { opacity: 0.5; cursor: not-allowed; box-shadow: none; }

    /* Utilidades y Modales */
    .d-none { display: none !important; }
    .tarjeta-receta { border: 2px solid var(--border); border-radius: 12px; cursor: pointer; transition: all 0.2s; background: var(--surface); }
    .tarjeta-receta:hover { border-color: var(--primary); box-shadow: 0 4px 12px var(--primary-soft); transform: translateY(-2px); }
    .tarjeta-receta .badge { font-size: 0.75rem; }

    /* ===== POS a pantalla completa ===== */
        .contenido:has(.pos-shell) { padding: 1rem 1.25rem; max-width: none; }
        .pos-container { font-size: 0.9rem; }

        .pos-shell {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 380px;
            gap: 1rem;
            height: calc(100vh - var(--topbar-height) - 2rem);
            min-height: 540px;
        }

        /* Izquierda: catálogo + carro */
        .pos-main { display: flex; flex-direction: column; gap: 1rem; min-height: 0; min-width: 0; }
        .pos-main .products-panel { flex: 3 1 0; }
        .pos-main .cart-panel     { flex: 2 1 0; }
        .pos-main .products-panel,
        .pos-main .cart-panel {
            display: flex !important;
            flex-direction: column;
            min-height: 0 !important;
            height: auto !important;
            max-height: none !important;
            overflow: hidden;
        }
        .pos-main .product-list,
        .pos-main .cart-items {
            flex: 1 1 auto;
            min-height: 0 !important;
            height: auto !important;
            max-height: none !important;
            overflow-y: auto;
        }
        .pos-main .empty-cart { flex: 1 1 auto; }
        .pos-shell .product-row,
        .pos-shell .cart-row { padding-top: .5rem !important; padding-bottom: .5rem !important; }

        /* Derecha: zona con scroll + cobro fijo abajo */
        .pos-side { display: flex; flex-direction: column; gap: .75rem; min-height: 0; min-width: 0; }
        .pos-side-scroll {
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: .75rem;
        }
        .pos-side .card-pos { margin: 0 !important; padding: .8rem 1rem !important; }
        .pos-side .checkout-panel { flex: 0 0 auto; }

        /* Cobro compacto */
        .pos-side .totals-row { padding: .1rem 0 !important; margin: 0 !important; font-size: .85rem; }
        .pos-side .totals-row.total { font-size: 1.3rem; margin-bottom: .6rem !important; }
        .pos-side .payment-grid {
            display: grid !important;
            grid-template-columns: repeat(4, 1fr);
            gap: .4rem;
            margin-bottom: .6rem !important;
        }
        .pos-side .payment-btn {
            padding: .45rem .2rem !important;
            font-size: .75rem !important;
            flex-direction: column;
            gap: .1rem;
        }
        .pos-side .btn-checkout { padding: .7rem !important; }

        @media (max-width: 1199.98px) {
            .pos-shell { grid-template-columns: minmax(0, 1fr) 430px; }
            .pos-main .products-panel { flex: 11 1 0; }
            .pos-main .cart-panel     { flex: 9 1 0; }
            .pos-side-scroll { overflow: visible; }
        }

        /* ===== Catálogo en cajitas ===== */
        .pos-main .product-list {
            display: grid !important;
            grid-template-columns: repeat(auto-fill, minmax(175px, 1fr));
            grid-auto-rows: min-content;
            align-content: start;
            gap: .6rem;
            padding: .75rem !important;
        }
        .prod-empty { grid-column: 1 / -1; }

        .prod-card {
            display: flex;
            flex-direction: column;
            gap: .3rem;
            padding: .65rem .75rem;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-sm);
            cursor: pointer;
            transition: var(--t-fast);
        }
        .prod-card:hover {
            border-color: var(--primary);
            box-shadow: var(--shadow);
            transform: translateY(-1px);
        }
        .prod-card .pc-name {
            font-weight: 600;
            font-size: .86rem;
            line-height: 1.25;
            color: var(--text);
            min-height: 2.5em;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .prod-card .pc-code  { font-size: .72rem; color: var(--text-muted); }
        .prod-card .pc-badges { display: flex; flex-wrap: wrap; gap: .25rem; min-height: 1.2rem; }
        .prod-card .pc-foot {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            margin-top: auto;
            padding-top: .25rem;
        }
        .prod-card .pc-price { font-weight: 700; font-size: 1rem; line-height: 1.15; color: var(--text); }
        .prod-card .pc-price small { font-size: .65rem; font-weight: 500; color: var(--text-muted); }
        .prod-card .pc-stock { font-size: .72rem; color: var(--text-muted); }
        .prod-card .pc-stock.low { color: var(--danger); font-weight: 600; }
        .prod-card .pc-add {
            width: 30px; height: 30px;
            flex-shrink: 0;
            border: none;
            border-radius: 8px;
            background: var(--primary-soft);
            color: var(--primary);
            display: flex; align-items: center; justify-content: center;
        }
        .prod-card:hover .pc-add { background: var(--primary); color: #fff; }

        /* ========================================
           DISTRIBUCIÓN PRINCIPAL DEL POS
        ======================================== */

        .contenido:has(.pos-shell) {
            width: 100%;
            max-width: none;
            padding: 1rem 1.25rem;
        }

        .pos-container {
            width: 100%;
            min-width: 0;
        }

        .pos-shell {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 380px;
            gap: 1rem;
            width: 100%;
            min-width: 0;
            min-height: 540px;
            height: calc(100vh - var(--topbar-height, 70px) - 2rem);
        }

        .pos-main,
        .pos-side {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            min-width: 0;
            min-height: 0;
        }

        .pos-main {
            overflow: hidden;
        }

        .pos-side {
            overflow-y: auto;
            padding-right: 3px;
        }

        .products-panel,
        .cart-panel,
        .card-pos {
            min-width: 0;
            background: var(--pos-surface);
            border: 1px solid var(--pos-border);
            border-radius: 12px;
        }

        /* ========================================
           RESPONSIVE
        ======================================== */

        @media (max-width: 1100px) {
            .pos-shell {
                grid-template-columns: minmax(0, 1fr) 330px;
            }
        }

        @media (max-width: 850px) {
            .contenido:has(.pos-shell) {
                padding: 0.75rem;
            }

            .pos-shell {
                display: flex;
                flex-direction: column;
                height: auto;
                min-height: 0;
            }

            .pos-main,
            .pos-side {
                overflow: visible;
            }
        }

        @media (max-width: 576px) {
            .pos-shell {
                gap: 0.75rem;
            }

            .pos-side {
                padding-right: 0;
            }
        }
</style>

<div class="container-fluid px-0 inventario-modulo">
    <div class="pos-container">

        @if ($errors->any())
            <div class="alert alert-danger mb-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success mb-3">{{ session('success') }}</div>
        @endif

        @if (!$aperturaCaja)
            <div class="card-pos mx-auto mt-5" style="max-width: 600px;">
                <h5 class="card-title mb-3"><span class="badge text-bg-secondary">Sin caja abierta</span></h5>
                <p class="text-muted mb-4">Debes abrir una caja antes de registrar una venta.</p>
                <form action="{{ route('caja.abrir') }}" method="POST" class="row g-3">
                    @csrf
                    <input type="hidden" name="redirect_to" value="{{ route('ventas.create') }}">
                    <div class="col-md-6">
                        <label class="form-label">Caja *</label>
                        <select name="caja_id" class="form-select" required>
                            <option value="">Selecciona una caja</option>
                            @foreach (\App\Models\Caja::activas()->get() as $caja)
                                <option value="{{ $caja->id }}">{{ $caja->descripcion }} ({{ $caja->numero_caja }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Saldo inicial *</label>
                        <input type="number" name="saldo_inicial" class="form-control" min="0" step="1" required>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-primary w-100">Abrir caja</button>
                    </div>
                </form>
            </div>
        @elseif ($ubicacionesVenta->isEmpty())
            <div class="alert alert-danger">No existe una Vitrina ni una Vitrina Refrigerada activa configurada.</div>
        @else

            @if (!$ubicacionesVenta->has('vitrina') || !$ubicacionesVenta->has('vitrina_refrigerada'))
                <div class="alert alert-warning mb-3">
                    No existe una {{ !$ubicacionesVenta->has('vitrina') ? 'Vitrina' : 'Vitrina Refrigerada' }} activa configurada.
                    Solo se ofrecen productos con stock en su ubicación de venta correspondiente.
                </div>
            @endif

            @php
                $pacientesParaJs = $pacientes->map(fn ($paciente) => [
                    'id' => $paciente->id,
                    'rut' => $paciente->rut,
                    'nombre' => $paciente->nombreCompleto(),
                    'convenio_id' => $paciente->convenio_id,
                ])->values();

                $pacienteSeleccionado = $pacientes->firstWhere(
                    'id',
                    (int) old('paciente_id', request()->integer('paciente_id'))
                );
            @endphp

            <form action="{{ route('ventas.store') }}" method="POST" id="form-venta" style="display: contents;">
                @csrf

                <div class="pos-shell">

                    {{-- ================= IZQUIERDA: catálogo + carro ================= --}}
                    <div class="pos-main">
                        <section class="products-panel">
                            <div class="search-area">
                                <div class="search-bar">
                                    <i class="bi bi-upc-scan"></i>
                                    <input type="text" id="searchInput" placeholder="Escanear código o buscar por nombre... (F2)" autocomplete="off">
                                </div>
                                <select id="producto-select" class="d-none">
                                    <option value="">Selecciona un producto</option>
                                    @foreach ($productos as $producto)
                                        <option value="{{ $producto['id'] }}"
                                            data-nombre="{{ $producto['nombre'] }}"
                                            data-codigo-barra="{{ $producto['codigo_barra'] ?? $producto['codigo'] ?? '' }}"
                                            data-precio="{{ $producto['precio_neto'] }}"
                                            data-disponible="{{ $producto['disponible'] }}"
                                            data-requiere-receta="{{ $producto['requiere_receta'] ? '1' : '0' }}"
                                            data-tipo-receta="{{ $producto['tipo_receta'] }}"
                                            data-promociones="{{ json_encode($producto['promociones'] ?? []) }}">
                                            {{ $producto['nombre'] }} ({{ $producto['codigo'] }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div id="aviso-filtro-promos" class="d-none">
                                <div class="d-flex align-items-center justify-content-between px-3 py-1 small"
                                     style="background: var(--warning-soft); color: var(--text);">
                                    <span><i class="bi bi-tag-fill text-warning"></i> Mostrando solo productos en promoción</span>
                                    <button type="button" class="btn btn-sm btn-link p-0" onclick="togglePromosFiltro()">Quitar filtro</button>
                                </div>
                            </div>

                            <div class="product-list" id="productList"></div>
                        </section>

                        <section class="cart-panel">
                            <div class="cart-header">
                                <h3><i class="bi bi-cart3 text-primary"></i> Carro de Venta</h3>
                                <div class="d-flex align-items-center gap-2">
                                    <span id="cartRecetas" class="badge d-none"></span>
                                    <span id="cartCount" style="font-size: 0.9rem; background: var(--primary-soft); color: var(--primary); padding: 0.25rem 0.75rem; border-radius: 12px; font-weight: 700;">0 ítems</span>
                                </div>
                            </div>
                            <div class="cart-items" id="cartItems"></div>
                            <div class="empty-cart" id="emptyCart">
                                <i class="bi bi-cart-x"></i>
                                <span>Aún no hay productos agregados.</span>
                            </div>
                        </section>
                    </div>

                    {{-- ================= DERECHA ================= --}}
                    <aside class="pos-side">

                        <div class="pos-side-scroll">

                            <div class="card-pos">
                                <div class="client-box" id="clientBox">
                                    <div class="client-avatar"><i class="bi bi-person"></i></div>
                                    <div class="client-info">
                                        <div class="client-name" id="display-paciente-nombre">Consumidor Final</div>
                                        <div class="client-meta" id="paciente-resultado">Sin registro</div>
                                        <div id="convenio-actual" class="client-conv" style="display:none;"></div>
                                    </div>
                                    <button type="button" class="btn-text" id="btn-toggle-rut">Buscar (F3)</button>
                                </div>

                                @can('gestionar_recetas')
                                    <button type="button" class="btn btn-link btn-sm p-0 mt-1 d-none" id="btn-recetas-paciente" onclick="abrirRecetasPaciente()">
                                        <i class="bi bi-file-medical"></i> Recetas del paciente (<span id="cnt-recetas-paciente">0</span>)
                                    </button>
                                @endcan

                                <div id="wrapper-buscar-rut" class="mt-2 d-none">
                                    <div class="d-flex gap-2">
                                        <input type="text" id="paciente-rut" class="form-control form-control-sm" placeholder="12.345.678-9" autocomplete="off">
                                        <button type="button" id="buscar-paciente" class="btn btn-primary btn-sm">Buscar</button>
                                    </div>
                                    @can('gestionar_pacientes')
                                        <a href="{{ route('pacientes.create', ['origen' => 'venta']) }}" class="btn btn-sm btn-outline-secondary w-100 mt-2">+ Nuevo Cliente</a>
                                    @endcan
                                </div>
                                <input type="hidden" name="paciente_id" id="paciente_id" value="{{ $pacienteSeleccionado?->id }}">

                                <div class="border-top mt-2 pt-2" id="descuentos-tarjeta">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <i class="bi bi-percent text-success"></i>
                                        <span class="fw-bold small">Descuentos</span>
                                    </div>
                                    <div id="descuentos-lista" class="small"></div>
                                    <input type="hidden" name="aplicar_convenio" id="aplicar_convenio" value="0">
                                </div>
                            </div>

                        </div>

                        <div class="card-pos checkout-panel">
                            <div>
                                <div class="totals-row">
                                    <span>Subtotal (precio lista)</span>
                                    <span id="totSubtotal">$0</span>
                                </div>
                                <div class="totals-row d-none" id="rowDescuento">
                                    <span id="lblDescuento">Descuento</span>
                                    <span id="totDescuento" class="text-success">-$0</span>
                                </div>
                                <div class="totals-row">
                                    <span>IVA 19%</span>
                                    <span id="totIva">$0</span>
                                </div>
                                <div class="totals-row total">
                                    <span>Total</span>
                                    <span>$<span id="total-aproximado">0</span></span>
                                </div>
                            </div>

                            <div class="payment-grid">
                                <button type="button" class="payment-btn" onclick="selectPayment('efectivo', this)"><i class="bi bi-cash"></i> Efectivo</button>
                                <button type="button" class="payment-btn" onclick="selectPayment('debito', this)"><i class="bi bi-credit-card"></i> Débito</button>
                                <button type="button" class="payment-btn" onclick="selectPayment('credito', this)"><i class="bi bi-credit-card-2-front"></i> Crédito</button>
                                <button type="button" class="payment-btn" onclick="selectPayment('transferencia', this)"><i class="bi bi-bank"></i> Transf.</button>
                            </div>

                            <div class="d-flex align-items-center gap-3 mb-2">
                                <span class="small fw-bold">Documento *</span>
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="radio" name="tipo_documento" id="doc_boleta" value="boleta" checked onchange="toggleFactura()">
                                    <label class="form-check-label small" for="doc_boleta">Boleta</label>
                                </div>
                                <div class="form-check mb-0">
                                    <input class="form-check-input" type="radio" name="tipo_documento" id="doc_factura" value="factura" onchange="toggleFactura()">
                                    <label class="form-check-label small" for="doc_factura">Factura</label>
                                </div>
                            </div>

                            <div id="campos_factura" class="d-none mb-2 p-2 bg-light rounded border">
                                <input type="text" name="rut_empresa" id="rut_empresa" class="form-control form-control-sm mb-2" placeholder="RUT empresa * (76.543.210-3)" data-rut>
                                <input type="text" name="razon_social" id="razon_social" class="form-control form-control-sm" placeholder="Razón social *">
                            </div>

                            <select name="metodo_pago" id="metodo_pago_real" class="d-none" required>
                                <option value="efectivo">Efectivo</option>
                                <option value="debito">Débito</option>
                                <option value="credito">Crédito</option>
                                <option value="transferencia">Transferencia</option>
                                <option value="cheque">Cheque</option>
                            </select>

                            <input type="text" name="referencia_transaccion" class="form-control form-control-sm mb-2" maxlength="100" placeholder="Ref. transacción (opcional)">

                            <div id="detalles-ocultos"></div>

                            <button type="submit" class="btn-checkout" id="btn-confirmar" disabled>
                                <i class="bi bi-check-circle-fill"></i> Confirmar venta
                            </button>
                            <small id="hint-confirmar" class="text-muted d-block text-center mt-1"></small>
                        </div>

                    </aside>
                </div>
            </form>

            {{-- MODAL DE RECETAS --}}
            <div class="modal fade" id="modalRecetas" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content" style="border-radius: var(--radius-lg); border: none; box-shadow: var(--shadow-lg);">
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title fw-bold" id="modalRecetasTitulo">Recetas</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                        </div>
                        <div class="modal-body">
                            <p class="text-muted mb-3" id="modalRecetasAviso"></p>
                            <div class="row g-3" id="modalRecetasLista"></div>
                        </div>
                        <div class="modal-footer border-0 pt-0 d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-secondary" onclick="actualizarRecetas()">
                                <i class="bi bi-arrow-clockwise me-1"></i> Actualizar recetas
                            </button>
                            <div class="d-flex gap-2">
                                @can('gestionar_recetas')
                                    <a href="#" id="modalBtnRegistrar" class="btn btn-outline-primary" target="_blank" rel="noopener">
                                        <i class="bi bi-plus-circle me-1"></i> Registrar nueva receta
                                    </a>
                                @endcan
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                let carrito = [];
                const convenios = @json($conveniosParaJs);
                const pacientes = @json($pacientesParaJs);
                const recetasDisponibles = @json($recetasParaJs);
                const recetasPaciente = @json($recetasPacienteParaJs);
                const puedeGestionarRecetas = @json(auth()->user()->can('gestionar_recetas'));
                const urlRecetasCrear = @json(auth()->user()->can('gestionar_recetas') ? route('recetas.create') : null);

                const pacienteInput = document.getElementById('paciente_id');
                const pacienteRutInput = document.getElementById('paciente-rut');
                const pacienteResultado = document.getElementById('paciente-resultado');
                const convenioActual = document.getElementById('convenio-actual');
                const productoSelect = document.getElementById('producto-select');
                const searchInput = document.getElementById('searchInput');
                const productList = document.getElementById('productList');
                const btnRecetasPaciente = document.getElementById('btn-recetas-paciente');

                let indiceReceta = null;
                let pacienteRecetas = pacienteInput.value;
                let selectedPaymentMethod = null;
                let convenioAplicado = false;
                let soloPromos = false;
                const promosCache = new Map();
                let catalogoConPaciente = null;
                const fmt = n => '$' + Math.round(n).toLocaleString('es-CL');

                const carritoItems = document.getElementById('cartItems');
                const emptyCart = document.getElementById('emptyCart');
                const detallesOcultos = document.getElementById('detalles-ocultos');
                const btnConfirmar = document.getElementById('btn-confirmar');
                const totalAproximado = document.getElementById('total-aproximado');
                const totSubtotal = document.getElementById('totSubtotal');
                const rowDescuento = document.getElementById('rowDescuento');
                const lblDescuento = document.getElementById('lblDescuento');
                const totDescuento = document.getElementById('totDescuento');
                const totIva = document.getElementById('totIva');

                function mostrarModalRecetas() {
                    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalRecetas')).show();
                }

                function cerrarModalRecetas() {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('modalRecetas'));
                    if (modal) modal.hide();
                }

                function urlRegistroReceta(item = null) {
                    if (!urlRecetasCrear) return '#';
                    const url = new URL(urlRecetasCrear, window.location.origin);
                    if (pacienteInput.value) url.searchParams.set('paciente_id', pacienteInput.value);
                    if (item) url.searchParams.set('producto_id', item.producto_id);
                    url.searchParams.set('origen', 'venta');
                    return url.toString();
                }

                function esc(texto) {
                    const div = document.createElement('div');
                    div.textContent = texto ?? '';
                    return div.innerHTML.replace(/"/g, '&quot;').replace(/'/g, '&#39;');
                }

                function renderCatalog() {
                    const query = searchInput.value.toLowerCase().trim();
                    const hayPaciente = !!obtenerPacienteActual();
                    let filtered = Array.from(productoSelect.options).slice(1);

                    if (soloPromos) filtered = filtered.filter(opt => promosDeProducto(opt.value).length > 0);

                    if (query) {
                        filtered = filtered.filter(opt =>
                            opt.dataset.nombre.toLowerCase().includes(query) ||
                            (opt.dataset.codigoBarra && opt.dataset.codigoBarra.includes(query))
                        );
                    }

                    if (filtered.length === 0) {
                        productList.innerHTML = `<div class="prod-empty" style="padding: 3rem; text-align: center; color: var(--text-muted);"><i class="bi bi-search" style="display:block; font-size:2rem; margin-bottom:0.5rem;"></i>${soloPromos ? 'No hay productos en promoción' : 'No se encontraron productos'}</div>`;
                        return;
                    }

                    productList.innerHTML = filtered.map(opt => {
                        const precio = Number(opt.dataset.precio);
                        const disponible = Number(opt.dataset.disponible);
                        const tipoReceta = opt.dataset.tipoReceta;
                        const promos = promosDeProducto(opt.value);

                        const mejorPct = promos
                            .filter(p => p.tipo === 'porcentaje' && (!p.solo_con_rut || hayPaciente))
                            .sort((a, b) => b.valor - a.valor)[0];
                        const precioFinal = mejorPct ? precio * (1 - mejorPct.valor / 100) : precio;

                        const receta = opt.dataset.requiereReceta === '1'
                            ? `<span class="badge bg-info">Receta${tipoReceta && tipoReceta !== 'ninguna' ? ' ' + esc(tipoReceta) : ''}</span>`
                            : '';

                        const insignias = promos.map(p => {
                            const bloqueada = p.solo_con_rut && !hayPaciente;
                            const precioPromo = p.tipo === 'porcentaje' ? ` · ${fmt(precio * (1 - p.valor / 100))}` : '';
                            return bloqueada
                                ? `<span class="badge bg-secondary" title="Se activa al identificar al cliente con su RUT"><i class="bi bi-lock-fill"></i> ${etiquetaPromo(p)}${precioPromo} con RUT</span>`
                                : `<span class="badge bg-warning">${etiquetaPromo(p)}${precioPromo}</span>`;
                        }).join('');

                        return `
                        <div class="prod-card" onclick="agregarDesdeLista('${opt.value}')">
                            <div class="pc-name">${esc(opt.dataset.nombre)}</div>
                            <div class="pc-code">${esc(opt.dataset.codigoBarra || 'S/C')}</div>
                            <div class="pc-badges">${receta}${insignias}</div>
                            <div class="pc-foot">
                                <div>
                                    <div class="pc-price">
                                        ${mejorPct ? `<s class="text-muted fw-normal" style="font-size:.7rem;">${fmt(precio)}</s> ` : ''}${fmt(precioFinal)} <small>+IVA</small>
                                    </div>
                                    <div class="pc-stock ${disponible <= 10 ? 'low' : ''}">Stock: ${disponible}</div>
                                </div>
                                <button type="button" class="pc-add"><i class="bi bi-plus-lg"></i></button>
                            </div>
                        </div>
                        `;
                    }).join('');
                }
                searchInput.addEventListener('input', renderCatalog);

                function normalizarRut(rut) { return String(rut).replace(/[.\-\s]/g, '').toUpperCase(); }
                function obtenerPacienteActual() { return pacientes.find(p => String(p.id) === pacienteInput.value) ?? null; }

                // ===================== RECETAS =====================

                function recetasParaProducto(productoId, tipo) {
                    return recetasDisponibles.filter(r => String(r.paciente_id) === pacienteInput.value
                        && String(r.producto_id) === String(productoId)
                        && (tipo === 'ninguna' || r.tipo === tipo));
                }
                function recetasValidasItem(item) {
                    return recetasParaProducto(item.producto_id, item.tipo_receta).filter(r => r.disponible >= item.cantidad);
                }
                function recetaDeItem(item) {
                    return recetasParaProducto(item.producto_id, item.tipo_receta).find(r => String(r.id) === String(item.receta_detalle_id));
                }
                function recetaValidaItem(item) {
                    const receta = recetaDeItem(item);
                    return !!receta && item.cantidad <= receta.disponible;
                }

                // Si hay exactamente una receta válida, se asocia sola.
                function autoAsociarRecetas() {
                    carrito.forEach(item => {
                        if (!item.requiere_receta || recetaValidaItem(item)) return;
                        const validas = recetasValidasItem(item);
                        item.receta_detalle_id = validas.length === 1 ? validas[0].id : null;
                    });
                }

                function motivoSinReceta(item) {
                    const delProducto = recetasDisponibles.filter(r =>
                        String(r.paciente_id) === pacienteInput.value &&
                        String(r.producto_id) === String(item.producto_id));

                    if (!delProducto.length) return 'el paciente no tiene recetas vigentes para este producto';

                    const tipoOk = delProducto.filter(r => item.tipo_receta === 'ninguna' || r.tipo === item.tipo_receta);
                    if (!tipoOk.length) return `hay recetas de tipo "${delProducto[0].tipo}" y se requiere "${item.tipo_receta}"`;

                    const maxDisp = Math.max(...tipoOk.map(r => Number(r.disponible)));
                    return `la receta tiene saldo para ${maxDisp} unidad(es) y el carro lleva ${item.cantidad}`;
                }

                function enfocarCliente() {
                    document.getElementById('wrapper-buscar-rut').classList.remove('d-none');
                    pacienteRutInput.focus();
                }

                function chipReceta(item, index) {
                    const base = 'display:inline-flex;flex-wrap:wrap;align-items:center;gap:.4rem;margin-top:.4rem;padding:.2rem .6rem;border-radius:8px;font-size:.75rem;';
                    const boton = (texto, accion) => `<button type="button" class="btn btn-sm btn-light py-0 px-2" style="font-size:.72rem;" onclick="${accion}">${texto}</button>`;

                    if (recetaValidaItem(item)) {
                        const r = recetaDeItem(item);
                        const hayOtras = recetasValidasItem(item).length > 1;
                        return `<div style="${base}background:var(--success-soft);color:var(--success);"><i class="bi bi-check-circle-fill"></i> Receta #${esc(r.numero)} · quedan ${r.disponible}${hayOtras ? ' ' + boton('Cambiar', `abrirSelectorReceta(${index})`) : ''}</div>`;
                    }

                    if (!obtenerPacienteActual()) {
                        return `<div style="${base}background:var(--surface-3);color:var(--text-muted);"><i class="bi bi-person"></i> Requiere receta · identifica al cliente ${boton('Buscar (F3)', 'enfocarCliente()')}</div>`;
                    }

                    const validas = recetasValidasItem(item);
                    if (validas.length) {
                        return `<div style="${base}background:var(--warning-soft);color:var(--warning);"><i class="bi bi-exclamation-triangle-fill"></i> Falta receta ${boton(`Elegir (${validas.length})`, `abrirSelectorReceta(${index})`)}</div>`;
                    }

                    const registrar = puedeGestionarRecetas
                        ? `<a class="btn btn-sm btn-light py-0 px-2" style="font-size:.72rem;" href="${esc(urlRegistroReceta(item))}" target="_blank" rel="noopener">Registrar</a>`
                        : '';
                    return `<div style="${base}background:var(--danger-soft);color:var(--danger);"><i class="bi bi-file-earmark-x"></i> Sin receta válida: ${esc(motivoSinReceta(item))} ${registrar} ${boton('<i class="bi bi-arrow-clockwise"></i> Actualizar', 'actualizarRecetas()')}</div>`;
                }

                function actualizarChipRecetas() {
                    const chip = document.getElementById('cartRecetas');
                    const conReceta = carrito.filter(i => i.requiere_receta);
                    if (!conReceta.length) { chip.className = 'badge d-none'; return; }
                    const listas = conReceta.filter(i => recetaValidaItem(i)).length;
                    chip.className = 'badge ' + (listas === conReceta.length ? 'bg-success' : 'bg-warning');
                    chip.textContent = `Recetas ${listas}/${conReceta.length}`;
                }

                function abrirSelectorReceta(index) {
                    const item = carrito[index];
                    if (!item?.requiere_receta) return;

                    const paciente = obtenerPacienteActual();
                    if (!paciente) { enfocarCliente(); return; }

                    indiceReceta = index;
                    const validas = recetasValidasItem(item);

                    document.getElementById('modalRecetasTitulo').textContent = `Receta para ${item.nombre}`;
                    document.getElementById('modalRecetasAviso').textContent = `Paciente: ${paciente.nombre} · Cantidad requerida: ${item.cantidad}`;

                    const registrar = document.getElementById('modalBtnRegistrar');
                    if (registrar) registrar.href = urlRegistroReceta(item);

                    const lista = document.getElementById('modalRecetasLista');
                    lista.replaceChildren();

                    if (!validas.length) {
                        const vacio = document.createElement('div');
                        vacio.className = 'col-12 text-center py-4 text-muted';
                        const ico = document.createElement('i');
                        ico.className = 'bi bi-file-earmark-x fs-1 d-block mb-2';
                        const txt = document.createElement('div');
                        txt.textContent = `Sin receta válida: ${motivoSinReceta(item)}. Si la acabas de registrar o aprobar, usa "Actualizar recetas".`;
                        vacio.append(ico, txt);
                        lista.appendChild(vacio);
                    } else {
                        validas.forEach(r => {
                            const elegida = String(r.id) === String(item.receta_detalle_id);
                            lista.insertAdjacentHTML('beforeend', `
                                <div class="col-md-6">
                                    <div class="tarjeta-receta p-3 ${elegida ? 'border border-success' : ''}" onclick="asociarRecetaDesdeModal('${r.id}')">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="fw-bold mb-0 text-primary">#${esc(r.numero)}</h6>
                                            <span class="badge bg-success">${r.disponible} disp.</span>
                                        </div>
                                        <p class="small text-muted mb-1">Emisión: ${esc(r.emision)}</p>
                                        <p class="small text-muted mb-0">Vence: ${esc(r.vencimiento)}</p>
                                    </div>
                                </div>
                            `);
                        });
                    }

                    mostrarModalRecetas();
                }

                function abrirRecetasPaciente() {
                    const paciente = obtenerPacienteActual();
                    if (!paciente) { enfocarCliente(); return; }

                    indiceReceta = null;
                    document.getElementById('modalRecetasTitulo').textContent = `Recetas de ${paciente.nombre}`;
                    document.getElementById('modalRecetasAviso').textContent = 'Recetas registradas del paciente.';

                    const registrar = document.getElementById('modalBtnRegistrar');
                    if (registrar) registrar.href = urlRegistroReceta();

                    const lista = document.getElementById('modalRecetasLista');
                    lista.replaceChildren();

                    const recetas = recetasPaciente.filter(r => String(r.paciente_id) === pacienteInput.value);

                    if (!recetas.length) {
                        lista.innerHTML = `<div class="col-12 text-center py-4 text-muted"><i class="bi bi-file-earmark-x fs-1 d-block mb-2"></i>Este paciente no tiene recetas registradas.</div>`;
                    } else {
                        recetas.forEach(r => {
                            lista.insertAdjacentHTML('beforeend', `
                                <div class="col-md-6">
                                    <div class="tarjeta-receta p-3">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="fw-bold mb-0 text-primary">#${esc(r.numero)}</h6>
                                            <span class="badge ${r.disponible ? 'bg-success' : 'bg-secondary'}">${r.disponible ? 'Con saldo' : 'Sin saldo'}</span>
                                        </div>
                                        <p class="small text-muted mb-1">Estado: ${esc(r.estado)}</p>
                                        <p class="small text-muted mb-1">Emisión: ${esc(r.emision)} · Vence: ${esc(r.vencimiento)}</p>
                                        <p class="small text-muted mb-1">${esc(r.medico)}</p>
                                        <a class="small" href="${esc(r.url)}" target="_blank" rel="noopener">Ver receta</a>
                                    </div>
                                </div>
                            `);
                        });
                    }

                    mostrarModalRecetas();
                }

                function asociarRecetaDesdeModal(recetaId) {
                    const item = carrito[indiceReceta];
                    if (!item) return;
                    item.receta_detalle_id = recetaId;
                    cerrarModalRecetas();
                    renderCarrito();
                    searchInput.focus();
                }

                // F4 y el submit: atiende el primer producto con receta pendiente.
                function atenderReceta() {
                    const idx = carrito.findIndex(i => i.requiere_receta && !recetaValidaItem(i));
                    if (idx >= 0) { abrirSelectorReceta(idx); return; }
                    if (puedeGestionarRecetas) abrirRecetasPaciente();
                }

                // Guarda el carro y recarga para traer recetas recién registradas o aprobadas.
                function actualizarRecetas() {
                    guardarCarrito();
                    location.reload();
                }

                // ===================== CONVENIOS Y PROMOCIONES =====================

                function obtenerConvenioDisponible() {
                    const paciente = obtenerPacienteActual();
                    return paciente?.convenio_id ? convenios[paciente.convenio_id] ?? null : null;
                }

                function obtenerConvenioActual() {
                    return convenioAplicado ? obtenerConvenioDisponible() : null;
                }

                function calcularEstimacion(productoId, precio) {
                    const convenio = obtenerConvenioActual();
                    if (!convenio) return { precioFinal: precio, texto: 'Sin convenio' };

                    const cobertura = convenio.coberturas[String(productoId)] ?? null;
                    if (cobertura?.copago_fijo > 0) {
                        const copago = Math.min(precio, Number(cobertura.copago_fijo));
                        return { precioFinal: copago, texto: `Copago fijo $${Math.round(copago).toLocaleString('es-CL')}` };
                    }
                    if (cobertura?.copago_pct !== null && cobertura?.copago_pct !== undefined) {
                        const copagoPct = Math.max(0, Math.min(100, Number(cobertura.copago_pct)));
                        return { precioFinal: precio * (copagoPct / 100), texto: `Copago ${copagoPct}%` };
                    }
                    const descuento = Math.max(0, Math.min(100, Number(convenio.descuento_pct ?? 0)));
                    return { precioFinal: precio * (1 - descuento / 100), texto: descuento > 0 ? `${descuento}% desc.` : 'Sin desc.' };
                }

                function promosDeProducto(productoId) {
                    const key = String(productoId);
                    if (!promosCache.has(key)) {
                        const opcion = Array.from(productoSelect.options).find(o => o.value === key);
                        let promos = [];
                        try { promos = JSON.parse(opcion?.dataset.promociones || '[]'); } catch (e) {}
                        promosCache.set(key, promos);
                    }
                    return promosCache.get(key);
                }

                function promosAplicables(item) {
                    const hayPaciente = !!obtenerPacienteActual();
                    return promosDeProducto(item.producto_id).filter(p => hayPaciente || !p.solo_con_rut);
                }

                function etiquetaPromo(p) {
                    if (p.tipo === 'porcentaje') return `-${p.valor}%`;
                    return p.valor <= 0 ? '2ª gratis' : `2ª a ${fmt(p.valor)}`;
                }

                function calcularLinea(item) {
                    const P = item.precio;
                    const q = item.cantidad;
                    const conv = calcularEstimacion(item.producto_id, P);
                    const hayConv = conv.precioFinal < P;

                    let mejor = { total: conv.precioFinal * q, etiqueta: hayConv ? conv.texto : '', origen: hayConv ? 'convenio' : null };

                    if (item.aplicar_promocion !== false) {
                        promosAplicables(item).forEach(p => {
                            let total;
                            if (p.tipo === 'porcentaje') {
                                total = P * (1 - Math.max(0, Math.min(100, p.valor)) / 100) * q;
                            } else {
                                const segunda = Math.min(P, Math.max(0, p.valor));
                                const pares = Math.floor(q / 2);
                                total = (q - pares) * P + pares * segunda;
                            }
                            if (total < mejor.total) {
                                mejor = { total, etiqueta: 'Promo ' + etiquetaPromo(p), origen: 'promo' };
                            }
                        });
                    }
                    return mejor;
                }

                function togglePromo(index) {
                    const item = carrito[index];
                    item.aplicar_promocion = item.aplicar_promocion === false;
                    renderCarrito();
                }

                function togglePromosFiltro() {
                    soloPromos = !soloPromos;
                    document.getElementById('aviso-filtro-promos').classList.toggle('d-none', !soloPromos);
                    renderCatalog();
                    renderDescuentos();
                }

                function resumenPromos() {
                    let total = 0, conRut = 0;
                    Array.from(productoSelect.options).slice(1).forEach(opt => {
                        const ps = promosDeProducto(opt.value);
                        if (!ps.length) return;
                        total++;
                        if (ps.every(p => p.solo_con_rut)) conRut++;
                    });
                    return { total, conRut };
                }

                // ===================== CLIENTE =====================

                function mostrarPaciente(mensaje = 'Venta libre') {
                    const paciente = obtenerPacienteActual();
                    const convenio = obtenerConvenioDisponible();

                    if (pacienteRecetas !== pacienteInput.value) {
                        convenioAplicado = false;
                        carrito.forEach(item => { item.receta_detalle_id = null; });
                        pacienteRecetas = pacienteInput.value;
                    }

                    if (paciente) {
                        document.getElementById('display-paciente-nombre').textContent = paciente.nombre;
                        pacienteResultado.textContent = `RUT: ${paciente.rut}`;
                        if (convenio) {
                            convenioActual.style.display = 'inline-flex';
                            const pct = Number(convenio.descuento_pct ?? 0);
                            convenioActual.innerHTML = `<i class="bi bi-tag-fill"></i> ${esc(convenio.nombre)}${pct > 0 ? ` · ${pct}% desc.` : ''}`;
                        } else {
                            convenioActual.style.display = 'none';
                        }
                    } else {
                        document.getElementById('display-paciente-nombre').textContent = 'Consumidor Final';
                        pacienteResultado.textContent = mensaje;
                        convenioActual.style.display = 'none';
                    }

                    const hayPacienteAhora = !!paciente;
                    if (hayPacienteAhora !== catalogoConPaciente) {
                        catalogoConPaciente = hayPacienteAhora;
                        renderCatalog();
                    }

                    if (btnRecetasPaciente) {
                        btnRecetasPaciente.classList.toggle('d-none', !paciente);
                        document.getElementById('cnt-recetas-paciente').textContent =
                            recetasPaciente.filter(r => String(r.paciente_id) === pacienteInput.value).length;
                    }

                    renderDescuentos();
                    renderCarrito();
                }

                function toggleConvenio() {
                    convenioAplicado = !convenioAplicado;
                    mostrarPaciente();
                }

                function renderDescuentos() {
                    const lista    = document.getElementById('descuentos-lista');
                    const paciente = obtenerPacienteActual();
                    const convenio = obtenerConvenioDisponible();

                    lista.replaceChildren();
                    document.getElementById('aplicar_convenio').value = (convenioAplicado && convenio) ? '1' : '0';

                    function linea(texto) {
                        const d = document.createElement('div');
                        d.className = 'text-muted mb-1';
                        d.textContent = texto;
                        lista.appendChild(d);
                    }

                    if (!paciente) {
                        linea('Ingresa el RUT del cliente (F3) para ver sus descuentos.');
                    } else if (!convenio) {
                        linea('Este cliente no tiene convenio.');
                    } else {
                        const pct = Number(convenio.descuento_pct ?? 0);
                        const especiales = Object.keys(convenio.coberturas ?? {}).length;
                        const detalle = [
                            pct > 0 ? `${pct}% de descuento general` : null,
                            especiales > 0 ? `${especiales} producto(s) con cobertura especial` : null
                        ].filter(Boolean).join(' · ') || 'Convenio sin descuentos configurados';

                        const fila = document.createElement('div');
                        fila.className = 'd-flex align-items-center gap-2 p-2 rounded border' + (convenioAplicado ? ' border-success' : '');

                        const info = document.createElement('div');
                        info.className = 'flex-grow-1';
                        const nombre = document.createElement('div');
                        nombre.className = 'fw-semibold';
                        nombre.textContent = convenio.nombre;
                        const sub = document.createElement('div');
                        sub.className = 'text-muted';
                        sub.textContent = detalle;
                        info.append(nombre, sub);

                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'btn btn-sm ' + (convenioAplicado ? 'btn-outline-danger' : 'btn-success');
                        btn.textContent = convenioAplicado ? 'Quitar' : 'Aplicar';
                        btn.addEventListener('click', toggleConvenio);

                        fila.append(info, btn);
                        lista.appendChild(fila);
                    }

                    const { total, conRut } = resumenPromos();
                    if (total === 0) return;

                    const texto = paciente
                        ? `${total} producto(s) en promoción para este cliente.`
                        : `${total} producto(s) en promoción` + (conRut ? ` (${conRut} solo con RUT).` : '.');

                    const filaPromo = document.createElement('div');
                    filaPromo.className = 'd-flex align-items-center gap-2 p-2 rounded border mt-1';

                    const ico = document.createElement('i');
                    ico.className = 'bi bi-tag-fill text-warning';

                    const txt = document.createElement('div');
                    txt.className = 'flex-grow-1';
                    txt.textContent = texto;

                    const btnVer = document.createElement('button');
                    btnVer.type = 'button';
                    btnVer.className = 'btn btn-sm btn-outline-secondary';
                    btnVer.textContent = soloPromos ? 'Ocultar' : 'Ver';
                    btnVer.addEventListener('click', togglePromosFiltro);

                    filaPromo.append(ico, txt, btnVer);
                    lista.appendChild(filaPromo);
                }

                function buscarPaciente() {
                    const rutIngresado = pacienteRutInput.value.trim();
                    if (rutIngresado && !window.rutChilenoValido(rutIngresado)) {
                        pacienteInput.value = '';
                        mostrarPaciente('RUT no válido.');
                        return;
                    }

                    const rut = normalizarRut(rutIngresado);
                    const paciente = rut ? pacientes.find(p => normalizarRut(p.rut) === rut) : null;
                    pacienteInput.value = paciente ? String(paciente.id) : '';
                    mostrarPaciente(rut ? 'No encontrado. Puedes registrar uno nuevo.' : 'Ingresa un RUT.');

                    if (paciente) {
                        const idx = carrito.findIndex(i => i.requiere_receta && !recetaValidaItem(i) && recetasValidasItem(i).length > 1);
                        if (idx >= 0) abrirSelectorReceta(idx);
                    }
                }

                document.getElementById('btn-toggle-rut').addEventListener('click', () => {
                    const wrapper = document.getElementById('wrapper-buscar-rut');
                    wrapper.classList.toggle('d-none');
                    if (!wrapper.classList.contains('d-none')) pacienteRutInput.focus();
                });
                document.getElementById('buscar-paciente').addEventListener('click', buscarPaciente);
                pacienteRutInput.addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); buscarPaciente(); } });
                pacienteRutInput.addEventListener('input', () => { pacienteResultado.textContent = 'Presiona Buscar.'; });

                // ===================== CARRO =====================

                function agregarDesdeLista(prodId) {
                    const opcion = Array.from(productoSelect.options).find(o => o.value === prodId);
                    if (!opcion) return;

                    const precio = Number(opcion.dataset.precio);
                    const disponible = Number(opcion.dataset.disponible);
                    const requiereReceta = opcion.dataset.requiereReceta === '1';

                    const existente = carrito.find(item => item.producto_id === prodId);
                    const cantidadTotal = 1 + (existente?.cantidad ?? 0);

                    if (cantidadTotal > disponible) { alert('Stock insuficiente.'); return; }

                    if (existente) {
                        existente.cantidad = cantidadTotal;
                    } else {
                        carrito.push({
                            producto_id: prodId,
                            nombre: opcion.dataset.nombre,
                            cantidad: 1,
                            precio,
                            requiere_receta: requiereReceta,
                            tipo_receta: opcion.dataset.tipoReceta,
                            receta_detalle_id: null,
                            aplicar_promocion: true,
                        });
                    }

                    renderCarrito();
                    searchInput.value = '';
                    renderCatalog();

                    // Con 2 o más recetas posibles se abre el selector; con 1 ya se asoció sola.
                    if (requiereReceta) {
                        const idx = carrito.findIndex(i => i.producto_id === prodId);
                        const item = carrito[idx];
                        if (obtenerPacienteActual() && !recetaValidaItem(item) && recetasValidasItem(item).length > 1) {
                            abrirSelectorReceta(idx);
                        }
                    }
                }

                function procesarCodigoBarra() {
                    const codigo = searchInput.value.trim();
                    if (!codigo) return;
                    let opcion = Array.from(productoSelect.options).find(opt => String(opt.dataset.codigoBarra || '').trim() === codigo);

                    if (!opcion) {
                        const coincidencias = Array.from(productoSelect.options).slice(1)
                            .filter(opt => opt.dataset.nombre.toLowerCase().includes(codigo.toLowerCase()));
                        if (coincidencias.length !== 1) {
                            alert(coincidencias.length ? 'Hay varias coincidencias. Elige un producto de la lista.' : `Código ${codigo} no encontrado.`);
                            return;
                        }
                        opcion = coincidencias[0];
                    }

                    agregarDesdeLista(opcion.value);
                }

                function guardarCarrito() {
                    try {
                        sessionStorage.setItem('ventaCarrito', JSON.stringify({
                            carrito,
                            paciente_id: pacienteInput.value,
                            convenio_aplicado: convenioAplicado,
                            metodo: selectedPaymentMethod
                        }));
                    } catch (e) {}
                }

                function renderCarrito() {
                    autoAsociarRecetas();
                    guardarCarrito();
                    carritoItems.innerHTML = '';
                    detallesOcultos.innerHTML = '';
                    actualizarChipRecetas();

                    if (!carrito.length) {
                        carritoItems.style.display = 'none';
                        emptyCart.style.display = 'flex';
                        document.getElementById('cartCount').textContent = '0 ítems';
                        totalAproximado.textContent = '0';
                        totSubtotal.textContent = '$0';
                        totIva.textContent = '$0';
                        rowDescuento.classList.add('d-none');
                        sessionStorage.removeItem('ventaCarrito');
                        actualizarBotonConfirmar();
                        return;
                    }

                    emptyCart.style.display = 'none';
                    carritoItems.style.display = 'block';
                    document.getElementById('cartCount').textContent = `${carrito.reduce((s, i) => s + i.cantidad, 0)} ítems`;

                    let totalConIva = 0;
                    let totalLista = 0;

                    carrito.forEach((item, index) => {
                        const linea = calcularLinea(item);
                        const aplicables = promosAplicables(item);
                        const pistaSegunda = item.aplicar_promocion !== false && item.cantidad % 2 === 1
                            ? aplicables.find(p => p.tipo === 'segunda_unidad')
                            : null;

                        totalConIva += linea.total * 1.19;
                        totalLista += item.precio * item.cantidad;

                        carritoItems.insertAdjacentHTML('beforeend', `
                            <div class="cart-row">
                                <div class="ci-info">
                                    <div class="ci-name">${esc(item.nombre)}</div>
                                    <div class="ci-price">${fmt(item.precio)} c/u
                                        ${linea.origen ? `<span class="badge ${linea.origen === 'promo' ? 'bg-warning' : 'bg-success'}">${linea.etiqueta}</span>` : ''}
                                        ${aplicables.length ? `<button type="button" class="btn btn-sm btn-link p-0" style="font-size:0.72rem;" onclick="togglePromo(${index})">${item.aplicar_promocion === false ? 'Aplicar promo' : 'Quitar promo'}</button>` : ''}
                                    </div>
                                    ${pistaSegunda ? `<div class="small text-warning">Lleva 1 más y la 2ª unidad queda ${pistaSegunda.valor <= 0 ? 'gratis' : 'a ' + fmt(pistaSegunda.valor)}.</div>` : ''}
                                    ${item.requiere_receta ? chipReceta(item, index) : ''}
                                </div>
                                <div class="ci-controls">
                                    <button type="button" class="qty-btn" onclick="updateQty(${index}, -1)"><i class="bi bi-dash"></i></button>
                                    <span class="ci-qty">${item.cantidad}</span>
                                    <button type="button" class="qty-btn" onclick="updateQty(${index}, 1)"><i class="bi bi-plus"></i></button>
                                </div>
                                <div class="ci-total">${fmt(linea.total)}</div>
                                <button type="button" class="btn-del" onclick="removeFromCart(${index})"><i class="bi bi-x-circle-fill"></i></button>
                            </div>
                        `);

                        detallesOcultos.insertAdjacentHTML('beforeend', `
                            <input type="hidden" name="detalles[${index}][producto_id]" value="${item.producto_id}">
                            <input type="hidden" name="detalles[${index}][cantidad]" value="${item.cantidad}">
                            <input type="hidden" name="detalles[${index}][aplicar_promocion]" value="${item.aplicar_promocion === false ? 0 : 1}">
                            ${item.receta_detalle_id ? `<input type="hidden" name="detalles[${index}][receta_detalle_id]" value="${Number(item.receta_detalle_id)}">` : ''}
                        `);
                    });

                    const total     = Math.round(totalConIva);
                    const netoFinal = Math.round(totalConIva / 1.19);
                    const lista     = Math.round(totalLista);
                    const descuento = Math.max(0, lista - netoFinal);

                    totSubtotal.textContent = fmt(lista);
                    totIva.textContent = fmt(total - netoFinal);
                    totalAproximado.textContent = total.toLocaleString('es-CL');

                    rowDescuento.classList.toggle('d-none', descuento === 0);
                    if (descuento > 0) {
                        lblDescuento.textContent = 'Descuentos y promociones';
                        totDescuento.textContent = '-' + fmt(descuento);
                    }

                    actualizarBotonConfirmar();
                }

                function actualizarBotonConfirmar() {
                    const pendientes = carrito.filter(i => i.requiere_receta && !recetaValidaItem(i)).length;
                    let motivo = '';
                    if (!carrito.length) motivo = 'Agrega al menos un producto.';
                    else if (pendientes) motivo = pendientes === 1 ? 'Falta receta en 1 producto.' : `Falta receta en ${pendientes} productos.`;
                    else if (!selectedPaymentMethod) motivo = 'Selecciona un método de pago.';

                    btnConfirmar.disabled = motivo !== '';
                    document.getElementById('hint-confirmar').textContent = motivo;
                }

                function fijarCantidad(index, valor) {
                    const item = carrito[index];
                    const opcion = Array.from(productoSelect.options).find(o => o.value === item.producto_id);
                    const max = Number(opcion.dataset.disponible);
                    const nueva = parseInt(valor, 10);

                    if (!nueva || nueva < 1) { renderCarrito(); return; }
                    if (nueva > max) { alert('Límite de stock alcanzado'); renderCarrito(); return; }

                    item.cantidad = nueva;
                    renderCarrito();
                }

                function updateQty(index, delta) {
                    const nueva = carrito[index].cantidad + delta;
                    if (nueva < 1) { removeFromCart(index); return; }
                    fijarCantidad(index, nueva);
                }

                function removeFromCart(index) {
                    carrito.splice(index, 1);
                    renderCarrito();
                }

                function selectPayment(method, btn) {
                    document.querySelectorAll('.payment-btn').forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    selectedPaymentMethod = method;
                    document.getElementById('metodo_pago_real').value = method;
                    renderCarrito();
                }

                // ===================== EVENTOS =====================

                document.addEventListener('keydown', e => {
                    if (e.key === 'F2') { e.preventDefault(); searchInput.focus(); searchInput.select(); }
                    if (e.key === 'F3') { e.preventDefault(); document.getElementById('btn-toggle-rut').click(); }
                    if (e.key === 'F4') { e.preventDefault(); atenderReceta(); }
                });

                searchInput.addEventListener('keydown', e => {
                    if (e.key === 'Enter') { e.preventDefault(); procesarCodigoBarra(); }
                });

                document.getElementById('form-venta').addEventListener('submit', e => {
                    if (!carrito.length || !selectedPaymentMethod) { e.preventDefault(); return; }

                    if (carrito.some(item => item.requiere_receta && !recetaValidaItem(item))) {
                        e.preventDefault();
                        atenderReceta();
                        return;
                    }
                    sessionStorage.removeItem('ventaCarrito');
                    btnConfirmar.disabled = true;
                });

                document.getElementById('form-venta').addEventListener('keydown', e => {
                    if (e.key === 'Enter' && e.target.tagName === 'INPUT') e.preventDefault();
                });

                (function restaurarCarrito() {
                    let guardado = null;
                    try { guardado = JSON.parse(sessionStorage.getItem('ventaCarrito')); } catch (e) {}

                    const rechazado = @json(old('detalles', []));
                    const origen = rechazado.length ? rechazado : (guardado?.carrito ?? []);

                    origen.forEach(d => {
                        const id = String(d.producto_id);
                        const opcion = Array.from(productoSelect.options).find(o => o.value === id);
                        if (!opcion) return;
                        carrito.push({
                            producto_id: id,
                            nombre: opcion.dataset.nombre,
                            cantidad: Math.min(Number(d.cantidad), Number(opcion.dataset.disponible)),
                            precio: Number(opcion.dataset.precio),
                            requiere_receta: opcion.dataset.requiereReceta === '1',
                            tipo_receta: opcion.dataset.tipoReceta,
                            receta_detalle_id: d.receta_detalle_id ?? null,
                            aplicar_promocion: d.aplicar_promocion === undefined
                                ? true
                                : !(d.aplicar_promocion === '0' || d.aplicar_promocion === 0 || d.aplicar_promocion === false),
                        });
                    });

                    if (!pacienteInput.value && guardado?.paciente_id && pacientes.some(p => String(p.id) === String(guardado.paciente_id))) {
                        pacienteInput.value = guardado.paciente_id;
                    }
                    pacienteRecetas = pacienteInput.value;

                    const convenioRechazado = @json(old('aplicar_convenio'));
                    convenioAplicado = rechazado.length ? convenioRechazado === '1' : !!guardado?.convenio_aplicado;

                    const metodoRechazado = @json(old('metodo_pago'));
                    selectedPaymentMethod = rechazado.length ? (metodoRechazado || null) : (guardado?.metodo ?? null);
                })();

                if (selectedPaymentMethod) {
                    document.getElementById('metodo_pago_real').value = selectedPaymentMethod;
                    document.querySelectorAll('.payment-btn').forEach(b => {
                        b.classList.toggle('active', (b.getAttribute('onclick') || '').includes(`'${selectedPaymentMethod}'`));
                    });
                }

                const pacienteInicial = obtenerPacienteActual();
                pacienteRutInput.value = pacienteInicial?.rut ?? '';
                mostrarPaciente();
                renderCatalog();
                renderCarrito();
                searchInput.focus();

                function toggleFactura() {
                    const esFactura = document.getElementById('doc_factura').checked;
                    const campos = document.getElementById('campos_factura');
                    const rut = document.getElementById('rut_empresa');
                    const razon = document.getElementById('razon_social');

                    if (esFactura) {
                        campos.classList.remove('d-none');
                        rut.required = true;
                        razon.required = true;
                    } else {
                        campos.classList.add('d-none');
                        rut.required = false;
                        razon.required = false;
                    }
                }
            </script>

        @endif
    </div>
</div>
@endsection
