@extends('layouts.app')

@section('title', $promocion ? 'Editar promoción' : 'Nueva promoción')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h1 class="h3 mb-1">{{ $promocion ? 'Editar promoción' : 'Nueva promoción' }}</h1>
            <p class="text-muted mb-0">Descuento aplicado a un producto en el punto de venta</p>
        </div>
        <a href="{{ route('promociones.index') }}" class="btn btn-outline-secondary">Volver</a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="POST"
                  action="{{ $promocion ? route('promociones.update', $promocion) : route('promociones.store') }}">
                @csrf
                @if($promocion) @method('PUT') @endif

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Nombre *</label>
                        <input type="text" name="nombre" class="form-control" required
                               placeholder="Ej: Oferta de la semana"
                               value="{{ old('nombre', $promocion?->nombre) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Producto *</label>
                        <select name="producto_id" class="form-select" required>
                            <option value="">Seleccionar producto</option>
                            @foreach($productos as $producto)
                                <option value="{{ $producto->id }}"
                                    @selected((int) old('producto_id', $promocion?->producto_id) === $producto->id)>
                                    {{ $producto->nombre }} ({{ $producto->codigo_interno }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tipo de promoción *</label>
                        <select name="tipo" id="tipo" class="form-select" required>
                            <option value="porcentaje" @selected(old('tipo', $promocion?->tipo ?? 'porcentaje') === 'porcentaje')>
                                Porcentaje de descuento
                            </option>
                            <option value="segunda_unidad" @selected(old('tipo', $promocion?->tipo) === 'segunda_unidad')>
                                Segunda unidad a precio fijo
                            </option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" id="lblValor">Valor *</label>
                        <div class="input-group">
                            <input type="number" name="valor" class="form-control" min="0" step="0.01" required
                                   value="{{ old('valor', $promocion?->valor) }}">
                            <span class="input-group-text" id="sufijoValor">%</span>
                        </div>
                        <small class="text-muted" id="ayudaValor"></small>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Desde *</label>
                        <input type="date" name="fecha_inicio" class="form-control" required
                               value="{{ old('fecha_inicio', $promocion?->fecha_inicio?->format('Y-m-d') ?? now()->format('Y-m-d')) }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Hasta</label>
                        <input type="date" name="fecha_fin" class="form-control"
                               value="{{ old('fecha_fin', $promocion?->fecha_fin?->format('Y-m-d')) }}">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Observaciones</label>
                        <input type="text" name="observaciones" class="form-control"
                               value="{{ old('observaciones', $promocion?->observaciones) }}">
                    </div>

                    <div class="col-md-6">
                        <div class="form-check">
                            <input type="checkbox" name="solo_con_rut" value="1" class="form-check-input"
                                   id="solo_con_rut" @checked(old('solo_con_rut', $promocion?->solo_con_rut ?? false))>
                            <label class="form-check-label" for="solo_con_rut">
                                Solo si el cliente se identifica con su RUT
                            </label>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-check">
                            <input type="checkbox" name="activo" value="1" class="form-check-input"
                                   id="activo" @checked(old('activo', $promocion?->activo ?? true))>
                            <label class="form-check-label" for="activo">Promoción activa</label>
                        </div>
                    </div>

                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button class="btn btn-primary">
                        {{ $promocion ? 'Guardar cambios' : 'Crear promoción' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tipo = document.getElementById('tipo');
    const etiqueta = document.getElementById('lblValor');
    const sufijo = document.getElementById('sufijoValor');
    const ayuda = document.getElementById('ayudaValor');

    function actualizar() {
        if (tipo.value === 'porcentaje') {
            etiqueta.textContent = 'Porcentaje de descuento *';
            sufijo.textContent = '%';
            ayuda.textContent = 'Ej: 35 = el producto sale con 35 % de descuento.';
        } else {
            etiqueta.textContent = 'Precio neto de la 2ª unidad *';
            sufijo.textContent = '$';
            ayuda.textContent = 'Precio sin IVA de la segunda unidad (la primera paga precio normal). 1 = a $1 + IVA; 0 = gratis.';
        }
    }

    tipo.addEventListener('change', actualizar);
    actualizar();
});
</script>
@endsection
