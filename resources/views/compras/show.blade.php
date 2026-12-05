@extends('layouts.app')

@section('title', 'Orden de compra')

@section('content')
<div class="container-fluid px-0">

    {{-- Alertas --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->has('recepcion'))
        <div class="alert alert-danger">
            {{ $errors->first('recepcion') }}
        </div>
    @endif

    @if($errors->has('cierre'))
        <div class="alert alert-danger">
            {{ $errors->first('cierre') }}
        </div>
    @endif

    {{-- Cabecera --}}
    <div class="d-flex flex-wrap justify-content-between align-items-start mb-4">
        <div>
            <p class="text-uppercase text-primary small fw-semibold mb-1">
                Compras / Recepciones
            </p>

            <h1 class="h3 mb-1">
                Orden {{ $orden->numero_orden }}
                @if($orden->ordenOrigen)
                    <span class="badge bg-primary ms-2">Reposición de la orden {{ $orden->ordenOrigen->numero_orden }}</span>
                @endif
            </h1>

            <p class="text-muted mb-2">
                Creada el {{ $orden->fecha_orden->format('d/m/Y H:i') }}
            </p>

            <div class="d-flex gap-2">
                <a href="{{ route('compras.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Volver a Compras
                </a>

                @role('Bodeguero')
                @if($puedeRecibir)
                    <a href="{{ route('compras.recepciones.create', $orden) }}" class="btn btn-primary">
                        <i class="bi bi-box-arrow-in-down me-1"></i> Recibir mercadería
                    </a>
                @endif
                @endrole

                <!-- Botones PDF -->
                <a href="{{ route('compras.pdf', $orden) }}" class="btn btn-outline-danger">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Orden PDF
                </a>
                <a href="{{ route('compras.guia', $orden) }}" class="btn btn-outline-danger">
                    <i class="bi bi-truck me-1"></i> Guía Despacho
                </a>
                <a href="{{ route('compras.acta', $orden) }}" class="btn btn-outline-danger">
                    <i class="bi bi-file-earmark-text me-1"></i> Acta de Recepción
                </a>
            </div>
        </div>
    </div>

    {{-- Información general --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">

        <div class="row g-3">
            <div class="col-md-4">
                <div class="text-muted small">Proveedor</div>
                <div class="fw-semibold">
                    {{ $orden->proveedor->nombre_razon_social }}
                </div>
                <div class="small text-muted">
                    {{ $orden->proveedor->rut }}
                </div>
            </div>

            <div class="col-md-3">
                <div class="text-muted small">Entrega esperada</div>
                <div class="fw-semibold">
                    {{ $orden->fecha_entrega_esperada?->format('d/m/Y') ?? 'Sin definir' }}
                </div>
            </div>

            <div class="col-md-3">
                <div class="text-muted small">Responsable</div>
                <div class="fw-semibold">
                    {{ $orden->usuario->name }}
                </div>
            </div>

            <div class="col-md-2">
                <div class="text-muted small">Estado de la orden</div>
                <div>
                    @switch($orden->estado)
                        @case('pendiente')
                            <span class="badge bg-warning text-dark">Pendiente</span>
                            @break

                        @case('confirmada')
                            <span class="badge bg-info text-dark">Confirmada</span>
                            @break

                        @case('parcial')
                            <span class="badge bg-primary">Recepción parcial</span>
                            @break

                        @case('recibida')
                            <span class="badge bg-success">Recibida</span>
                            @break

                        @case('anulada')
                            <span class="badge bg-danger">Anulada</span>
                            @break
                    @endswitch
                </div>
            </div>
        </div>

        @if($orden->observaciones)
            <hr class="my-3">

            <div class="text-muted small">Observaciones</div>
            <div>{{ $orden->observaciones }}</div>
        @endif

    </div>
</div>

    {{-- Detalle de productos --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">Productos solicitados</h5>
        </div>

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Producto</th>
                        <th class="text-end">Solicitado</th>
                        <th class="text-end">Recibido</th>
                        <th class="text-end">Pendiente</th>
                        <th class="text-end">Precio unitario</th>
                        <th class="text-end">Subtotal</th>
                        <th>Estado</th>
                    </tr>
                </thead>

                <tbody>
                    @php
                        $total = 0;
                    @endphp

                    @foreach($orden->detalles as $detalle)
                        @php
                            $subtotal = $detalle->cantidad_solicitada * $detalle->precio_unitario;
                            $pendiente = $detalle->cantidadPendiente();
                            $total += $subtotal;
                        @endphp

                        <tr>
                            <td>
                                <div class="fw-semibold">
                                    {{ $detalle->producto->nombre }}
                                </div>

                                <div class="small text-muted">
                                    {{ $detalle->producto->codigo_interno }}
                                </div>
                            </td>

                            <td class="text-end">
                                {{ $detalle->cantidad_solicitada }}
                            </td>

                            <td class="text-end">
                                {{ $detalle->cantidad_recibida }}
                            </td>

                            <td class="text-end">
                                {{ $pendiente }}
                            </td>

                            <td class="text-end">
                                ${{ number_format($detalle->precio_unitario, 0, ',', '.') }}
                            </td>

                            <td class="text-end fw-semibold">
                                ${{ number_format($subtotal, 0, ',', '.') }}
                            </td>

                            <td>
                                @if($detalle->estado_linea === 'recibida')
                                    <span class="badge bg-success">Recibida</span>
                                @elseif($detalle->estado_linea === 'parcial')
                                    <span class="badge bg-primary">Parcial</span>
                                @elseif($detalle->estado_linea === 'cancelada')
                                    <span class="badge bg-danger">Cancelada</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pendiente</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>

                <tfoot class="table-light">
                    <tr>
                        <th colspan="5" class="text-end">
                            Total orden
                        </th>

                        <th class="text-end">
                            ${{ number_format($total, 0, ',', '.') }}
                        </th>

                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    @if($orden->recepciones->isNotEmpty())
        <section class="card border-0 shadow-sm mt-4">
            <div class="card-header"><h2 class="h5 mb-0">Recepciones registradas</h2></div>
            <ul class="list-group list-group-flush">
                @foreach($orden->recepciones as $recepcion)
                    <li class="list-group-item d-flex flex-wrap justify-content-between gap-2">
                        <span>Recepción #{{ $recepcion->id }} · {{ $recepcion->fecha_recepcion->format('d/m/Y H:i') }} · {{ ucfirst($recepcion->estado) }}</span>
                        <a href="{{ route('compras.recepciones.show', $recepcion) }}">Consultar recepción</a>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    @role('Químico Farmacéutico')
        @php
            $saldoPendienteOrden = $orden->detalles->sum(fn ($detalle) => $detalle->cantidadPendiente());
            $puedeCerrarSaldo = $saldoPendienteOrden > 0
                && !$orden->tieneRecepcionPendiente()
                && !in_array($orden->estado, ['anulada', 'recibida'], true);
        @endphp

        @if($saldoPendienteOrden > 0)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Saldo pendiente de cierre</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive mb-3">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Producto</th>
                                    <th class="text-end">Saldo</th>
                                    <th class="text-end">Valor pendiente</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orden->detalles as $detalle)
                                    @if($detalle->cantidadPendiente() > 0)
                                        <tr>
                                            <td>{{ $detalle->producto->nombre }}</td>
                                            <td class="text-end">{{ $detalle->cantidadPendiente() }}</td>
                                            <td class="text-end">${{ number_format($detalle->cantidadPendiente() * $detalle->precio_unitario, 0, ',', '.') }}</td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="fw-semibold">
                                    <td>Total</td>
                                    <td class="text-end">{{ $saldoPendienteOrden }}</td>
                                    <td class="text-end">${{ number_format($orden->detalles->sum(fn ($detalle) => $detalle->cantidadPendiente() * $detalle->precio_unitario), 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    @if($orden->tieneRecepcionPendiente())
                        <div class="alert alert-warning mb-0">
                            Primero debes aprobar o rechazar la recepción pendiente.
                        </div>
                    @else
                        <form id="form-cerrar-saldo" action="{{ route('compras.cerrar-saldo', $orden) }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="tipo_cierre" class="form-label">Tipo de cierre *</label>
                                    <select name="tipo_cierre" id="tipo_cierre" class="form-select" required>
                                        <option value="">Selecciona</option>
                                        <option value="nota_credito" @selected(old('tipo_cierre') === 'nota_credito')>Nota de crédito</option>
                                        <option value="perdida" @selected(old('tipo_cierre') === 'perdida')>Pérdida asumida</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="numero_documento" class="form-label">N° de documento *</label>
                                    <input type="text" name="numero_documento" id="numero_documento" class="form-control" value="{{ old('numero_documento') }}" maxlength="100" required>
                                </div>
                                <div class="col-md-12">
                                    <label for="observacion_cierre" class="form-label">Observación</label>
                                    <textarea name="observacion" id="observacion_cierre" class="form-control" rows="2" maxlength="2000">{{ old('observacion') }}</textarea>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-check">
                                        <input type="checkbox" name="volver_a_pedir" value="1" id="volver_a_pedir" class="form-check-input" @checked(old('volver_a_pedir'))>
                                        <label for="volver_a_pedir" class="form-check-label">Volver a pedir lo pendiente</label>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" id="btn-cerrar-saldo" class="btn btn-danger mt-3" @disabled(!$puedeCerrarSaldo)>Cerrar saldo pendiente</button>
                        </form>
                        <script>
                            document.getElementById('form-cerrar-saldo')?.addEventListener('submit', function (event) {
                                if (!confirm('¿Confirmas el cierre de todo el saldo pendiente de esta orden?')) {
                                    event.preventDefault();
                                    return;
                                }
                                document.getElementById('btn-cerrar-saldo').disabled = true;
                            });
                        </script>
                    @endif
                </div>
            </div>
        @endif
    @endrole

    @if($orden->cierresSaldo->isNotEmpty())
        <section class="card border-0 shadow-sm mt-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">Cierres de saldo</h5>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Documento</th>
                            <th>Tipo</th>
                            <th class="text-end">Cantidad</th>
                            <th class="text-end">Monto</th>
                            <th>Registró</th>
                            <th>Fecha</th>
                            <th>Reposición</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orden->cierresSaldo as $cierre)
                            <tr>
                                <td>{{ $cierre->numero_documento }}</td>
                                <td>{{ $cierre->tipo === 'nota_credito' ? 'Nota de crédito' : 'Pérdida asumida' }}</td>
                                <td class="text-end">{{ $cierre->cantidad_cerrada }}</td>
                                <td class="text-end">${{ number_format($cierre->monto, 0, ',', '.') }}</td>
                                <td>{{ $cierre->usuario->name }}</td>
                                <td>{{ $cierre->fecha_cierre->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($cierre->ordenReposicion)
                                        <a href="{{ route('compras.show', $cierre->ordenReposicion) }}">{{ $cierre->ordenReposicion->numero_orden }}</a>
                                    @else
                                        <span class="text-muted">Sin reposición</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endif
</div>
@endsection
