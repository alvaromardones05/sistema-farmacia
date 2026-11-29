@extends('layouts.app')

@section('title', 'Promociones')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h1 class="h3 mb-1">Convenios y promociones</h1>
            <p class="text-muted mb-0">Descuentos por cliente y promociones por producto</p>
        </div>

        <a href="{{ route('promociones.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Nueva promoción
        </a>
    </div>

    @include('convenios._tabs')

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Promoción</th>
                        <th>Producto</th>
                        <th class="text-center">Beneficio</th>
                        <th>Vigencia</th>
                        <th class="text-center">Condición</th>
                        <th class="text-center">Estado</th>
                        <th class="text-end"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($promociones as $promocion)
                        @php
                            $clase = [
                                'Vigente' => 'success', 'Programada' => 'info',
                                'Vencida' => 'secondary', 'Inactiva' => 'secondary',
                            ][$promocion->estado_visible];
                        @endphp
                        <tr>
                            <td><strong>{{ $promocion->nombre }}</strong></td>
                            <td>
                                {{ $promocion->producto?->nombre ?? '—' }}
                                <div class="small text-muted">{{ $promocion->producto?->codigo_interno }}</div>
                            </td>
                            <td class="text-center fw-semibold">{{ $promocion->etiqueta }}</td>
                            <td class="small">
                                {{ $promocion->fecha_inicio->format('d/m/Y') }} –
                                {{ $promocion->fecha_fin?->format('d/m/Y') ?? 'sin fecha de término' }}
                            </td>
                            <td class="text-center">
                                @if($promocion->solo_con_rut)
                                    <span class="badge text-bg-warning">Solo con RUT</span>
                                @else
                                    Todos
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge text-bg-{{ $clase }}">{{ $promocion->estado_visible }}</span>
                            </td>
                            <td class="text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('promociones.edit', $promocion) }}"
                                       class="btn btn-sm btn-outline-primary">Editar</a>

                                    <form method="POST" action="{{ route('promociones.destroy', $promocion) }}"
                                          onsubmit="return confirm('¿Eliminar esta promoción?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                No hay promociones registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($promociones->hasPages())
            <div class="card-footer bg-white border-0">{{ $promociones->links() }}</div>
        @endif
    </div>
</div>
@endsection
