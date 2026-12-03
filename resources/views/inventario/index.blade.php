@extends('layouts.app')

{{-- 1. Inyectamos los estilos al HEAD del layout --}}
@push('styles')
    @include('inventario._styles')
@endpush

{{-- 2. Definimos el título --}}
@section('title', 'Inventario')

{{-- 3. Abrimos la sección de contenido --}}
@section('content')


<div class="container-fluid px-0 inventario-modulo">

    {{-- ================= ENCABEZADO ================= --}}
<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
    <div>
        <h1 class="h3 mb-1">Inventario</h1>
        <p class="text-muted mb-0">Control y gestión del stock de la farmacia</p>
    </div>

    <div class="d-flex flex-wrap gap-2">
        @if (auth()->user()->can('ver_stock') || auth()->user()->can('gestionar_stock'))
            <a href="{{ route('inventario.canjes.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-arrow-repeat me-1"></i>
                Canjes
            </a>
        @endif

        @can('gestionar_stock')
            <a href="{{ route('inventario.transferir.form') }}" class="btn btn-primary">
                <i class="bi bi-arrow-left-right me-1"></i>
                Nuevo traslado
            </a>

            <a href="{{ route('inventario.ajustar.form') }}" class="btn btn-outline-secondary">
                <i class="bi bi-sliders me-1"></i>
                Nuevo ajuste
            </a>
        @endcan
    </div>
</div>

    {{-- ================= MENSAJES ================= --}}
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- ================= UBICACIONES ================= --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body pb-0">

            <div class="nav nav-tabs border-0 gap-2">

                @foreach ([
                    'vitrina' => ['Vitrina', 'shop'],
                    'vitrina_refrigerada' => ['Vitrina Refrigerada', 'snow'],
                    'bodega' => ['Bodega', 'box-seam'],
                    'frigorifica' => ['Frigorífica', 'snow'],
                    'cuarentena' => ['No aptos', 'exclamation-triangle'],
                    'canje' => ['Canje', 'arrow-repeat'],
                ] as $tipo => [$etiqueta, $icono])
                @if($ubicacionesTabs->has($tipo))
                    <a href="{{ route('inventario.index', [
                        'tipo' => $tipo,
                        'producto_id' => request('producto_id'),
                        'buscar' => request('buscar')
                    ]) }}"
                       class="nav-link px-3 py-2 {{ $tipoActual === $tipo ? 'active fw-semibold' : 'text-secondary' }}">

                        <i class="bi bi-{{ $icono }} me-1"></i>
                        {{ $etiqueta }}
                    </a>
                @endif

                @endforeach

            </div>

        </div>

        <div class="card-body border-top">
            <h5 class="mb-1">{{ $ubicacionActual->nombre }}</h5>
            <small class="text-muted">
                Stock disponible actualmente en esta ubicación
            </small>
        </div>
    </div>

    {{-- ================= RESUMEN ================= --}}
    <div class="row g-3 mb-4">

        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100 tarjeta-resumen">
                <div class="card-body d-flex align-items-center gap-3">

                    <div class="tarjeta-icon bg-primary-subtle text-primary">
                        <i class="bi bi-box-seam"></i>
                    </div>

                    <div>
                        <div class="etiqueta">Stock en ubicación</div>
                        <div class="valor text-primary">
                            {{ $stockTotalUnidades }}
                        </div>
                        <div class="text-muted small">unidades</div>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <a href="{{ route('inventario.alertas') }}" class="text-decoration-none">

                <div class="card border-0 shadow-sm h-100 tarjeta-resumen tarjeta-clickable">
                    <div class="card-body d-flex align-items-center gap-3">

                        <div class="tarjeta-icon bg-danger-subtle text-danger">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>

                        <div>
                            <div class="etiqueta">Stock crítico</div>
                            <div class="valor text-danger">
                                {{ $stockCriticoCount }}
                            </div>
                            <div class="text-muted small">productos</div>
                        </div>

                    </div>
                </div>

            </a>
        </div>

        <div class="col-6 col-xl-3">
            <a href="{{ route('inventario.proximos-vencer') }}" class="text-decoration-none">

                <div class="card border-0 shadow-sm h-100 tarjeta-resumen tarjeta-clickable">
                    <div class="card-body d-flex align-items-center gap-3">

                        <div class="tarjeta-icon bg-warning-subtle text-warning">
                            <i class="bi bi-calendar-event"></i>
                        </div>

                        <div>
                            <div class="etiqueta">Próx. a vencer</div>
                            <div class="valor text-warning">
                                {{ $porVencerCount }}
                            </div>
                            <div class="text-muted small">lotes</div>
                        </div>

                    </div>
                </div>

            </a>
        </div>

        <div class="col-6 col-xl-3">
            <a href="{{ route('inventario.proximos-vencer') }}?dias=0"
               class="text-decoration-none">

                <div class="card border-0 shadow-sm h-100 tarjeta-resumen tarjeta-clickable">
                    <div class="card-body d-flex align-items-center gap-3">

                        <div class="tarjeta-icon bg-secondary-subtle text-secondary">
                            <i class="bi bi-x-octagon"></i>
                        </div>

                        <div>
                            <div class="etiqueta">Vencidos</div>
                            <div class="valor text-dark">
                                {{ $vencidosCount }}
                            </div>
                            <div class="text-muted small">lotes</div>
                        </div>

                    </div>
                </div>

            </a>
        </div>

    </div>

    {{-- ================= FILTROS ================= --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <form method="GET">
                <input type="hidden" name="tipo" value="{{ $tipoActual }}">

                <div class="row g-3 align-items-end">

                    <div class="col-md-4">
                        <label class="form-label">Producto</label>

                        <select name="producto_id" class="form-select">
                            <option value="">Todos los productos</option>

                            @foreach ($productos as $producto)
                                <option value="{{ $producto->id }}"
                                    @selected(request('producto_id') == $producto->id)>

                                    {{ $producto->nombre }}

                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-5">
                        <label class="form-label">Buscar</label>

                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="bi bi-search text-muted"></i>
                            </span>

                            <input type="text"
                                   name="buscar"
                                   value="{{ request('buscar') }}"
                                   class="form-control"
                                   placeholder="Nombre, código o lote">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="d-flex gap-2">

                            <button type="submit" class="btn btn-primary flex-grow-1">
                                Filtrar
                            </button>

                            @if(request()->hasAny(['producto_id', 'buscar']))
                                <a href="{{ route('inventario.index', ['tipo' => $tipoActual]) }}"
                                   class="btn btn-outline-secondary"
                                   title="Limpiar filtros">

                                    <i class="bi bi-x-lg"></i>
                                </a>
                            @endif

                        </div>
                    </div>

                </div>
            </form>

        </div>
    </div>

    {{-- ================= STOCK ================= --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">

        <div>
            <h5 class="mb-0">
                Stock en {{ $ubicacionActual->nombre }}
            </h5>

            <small class="text-muted">
                {{ $stock->total() }}
                {{ $stock->total() === 1 ? 'producto encontrado' : 'productos encontrados' }}
            </small>
        </div>

        <div class="d-flex gap-2">

            <a href="{{ route('inventario.alertas') }}"
               class="btn btn-sm btn-outline-danger">

                <i class="bi bi-exclamation-triangle me-1"></i>
                Alertas
            </a>

            <a href="{{ route('inventario.proximos-vencer') }}"
               class="btn btn-sm btn-outline-warning">

                <i class="bi bi-calendar-event me-1"></i>
                Vencimientos
            </a>

            <a href="{{ route('inventario.historial') }}"
               class="btn btn-sm btn-outline-secondary">

                <i class="bi bi-clock-history me-1"></i>
                Historial
            </a>

        </div>

    </div>


    {{-- ================= CATÁLOGO DE INVENTARIO ================= --}}

    <div class="inventario-grid">

        @forelse ($stock as $s)

            @php
                $cantidad = (int) $s->cantidad_total;
                $critico = $s->producto?->stock_critico ?? 0;
                $minimo = $s->producto?->stock_minimo ?? 0;

                $descuadrePendiente = ($descuadresPendientes ?? collect())
                    ->first(function ($descuadre) use ($s, $ubicacionActual) {
                        return (int) $descuadre->producto_id === (int) $s->producto_id
                            && (int) $descuadre->ubicacion_id === (int) $ubicacionActual->id;
                    });

                if ($cantidad <= 0) {
                    [$estadoTexto, $estadoBadge] = ['Agotado', 'secondary'];
                } elseif ($cantidad <= $critico) {
                    [$estadoTexto, $estadoBadge] = ['Crítico', 'danger'];
                } elseif ($cantidad <= $minimo) {
                    [$estadoTexto, $estadoBadge] = ['Bajo', 'warning'];
                } else {
                    [$estadoTexto, $estadoBadge] = ['Normal', 'success'];
                }
            @endphp

            <article class="inventario-grid-card">

                {{-- ENCABEZADO --}}
                <div class="inventario-grid-header">

                    <div class="inventario-grid-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>

                    <span class="badge text-bg-{{ $descuadrePendiente ? 'warning' : $estadoBadge }}">
                        {{ $descuadrePendiente ? 'Pendiente de aprobación' : $estadoTexto }}
                    </span>

                </div>

                {{-- PRODUCTO --}}
                <div class="inventario-grid-producto">

                    <h6>
                        {{ $s->producto?->nombre ?? 'Producto no disponible' }}
                    </h6>

                    <div>
                        {{ $s->producto?->codigo_interno ?? 'Sin código' }}
                    </div>

                    @if($s->producto?->concentracion)
                        <small>{{ $s->producto->concentracion }}</small>
                    @endif

                    @if($descuadrePendiente)
                        <small class="text-warning d-block mt-1">
                            Ajuste:
                            {{ $descuadrePendiente->diferencia > 0 ? '+' : '' }}
                            {{ $descuadrePendiente->diferencia }} uds
                        </small>
                    @endif

                </div>

                {{-- INFORMACIÓN --}}
                <div class="inventario-grid-info">

                    <div>
                        <span>Stock actual</span>
                        <strong>{{ $cantidad }}</strong>
                        <small>unidades</small>
                    </div>

                    <div>
                        <span>Lotes</span>
                        <strong>{{ $s->lotes_count }}</strong>
                        <small>registrados</small>
                    </div>

                </div>

                {{-- UBICACIÓN --}}
                <div class="inventario-grid-ubicacion">
                    <i class="bi bi-geo-alt me-1"></i>
                    {{ $ubicacionActual->nombre }}
                </div>

                {{-- ACCIONES --}}
                @can('gestionar_stock')

                    @if(in_array($ubicacionActual->tipo, [
                        'bodega',
                        'frigorifica',
                        'vitrina',
                        'vitrina_refrigerada'
                    ], true))

                        <div class="inventario-grid-actions">

                            @if($cantidad > 0)

                                <button type="button"
                                        class="btn btn-sm btn-outline-success"
                                        onclick="openTraslado(this)"
                                        data-producto-id="{{ $s->producto_id }}"
                                        data-producto-nombre="{{ $s->producto?->nombre }}"
                                        data-producto-codigo="{{ $s->producto?->codigo_interno }}"
                                        data-producto-detalle="{{ $s->producto?->concentracion }}"
                                        data-producto-condicion="{{ $s->producto?->condicion_almacenamiento }}"
                                        data-ubicacion-id="{{ $ubicacionActual->id }}"
                                        data-ubicacion-tipo="{{ $ubicacionActual->tipo }}"
                                        data-ubicacion-nombre="{{ $ubicacionActual->nombre }}">
                                    <i class="bi bi-arrow-left-right me-1"></i>
                                    Trasladar
                                </button>

                            @endif

                            <button type="button"
                                    class="btn btn-sm btn-outline-secondary"
                                    onclick="openAjuste(this)"
                                    data-producto-id="{{ $s->producto_id }}"
                                    data-producto-nombre="{{ $s->producto?->nombre }}"
                                    data-producto-codigo="{{ $s->producto?->codigo_interno }}"
                                    data-ubicacion-id="{{ $ubicacionActual->id }}"
                                    data-ubicacion-nombre="{{ $ubicacionActual->nombre }}"
                                    data-controlado="{{ $s->producto?->es_controlado ? 1 : 0 }}">
                                <i class="bi bi-sliders me-1"></i>
                                Ajustar
                            </button>

                            @if($cantidad > 0)

                                <button type="button"
                                        class="btn btn-sm btn-outline-warning"
                                        onclick="openNoApto(this)"
                                        data-producto-id="{{ $s->producto_id }}"
                                        data-producto-nombre="{{ $s->producto?->nombre }}"
                                        data-producto-codigo="{{ $s->producto?->codigo_interno }}"
                                        data-ubicacion-id="{{ $ubicacionActual->id }}"
                                        data-ubicacion-nombre="{{ $ubicacionActual->nombre }}">
                                    <i class="bi bi-exclamation-triangle me-1"></i>
                                    Marcar como no apto
                                </button>

                            @endif

                        </div>

                    @endif

                @endcan

            </article>

        @empty

            <div class="inventario-grid-empty">
                <i class="bi bi-inbox"></i>
                <h6>No se encontraron productos</h6>
                <p>
                    @if(request()->filled('producto_id') || request()->filled('buscar'))
                        No hay productos que coincidan con los filtros aplicados.
                    @else
                        No hay productos con stock en {{ $ubicacionActual->nombre }}.
                    @endif
                </p>

                @if(request()->filled('producto_id') || request()->filled('buscar'))
                    <a href="{{ route('inventario.index', ['tipo' => $tipoActual]) }}"
                       class="btn btn-sm btn-outline-secondary">
                        Limpiar filtros
                    </a>
                @endif
            </div>

        @endforelse

    </div>

    @if($stock->hasPages())
        <div class="mt-4">
            {{ $stock->withQueryString()->links() }}
        </div>
    @endif


</div>

@include('inventario._modal-traslado')
@include('inventario._modal-ajuste')
@include('inventario._modal-no-apto')
@endsection
