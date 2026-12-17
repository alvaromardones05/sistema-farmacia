<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Lote;
use App\Models\Stock;
use App\Models\UbicacionAlmacen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\DescuadreStockControlado;
use App\Models\MovimientoStock;
use Illuminate\Validation\ValidationException;


class InventarioController extends Controller
{
// ===================== LISTAR (tabla plana + filtros + resumen) =====================

    public function index(Request $request)
{
    $tiposPermitidos = ['bodega', 'frigorifica', 'vitrina', 'vitrina_refrigerada', 'cuarentena', 'canje'];
    $tipoActual = $request->get('tipo', 'bodega');

    if (!in_array($tipoActual, $tiposPermitidos, true)) {
        $tipoActual = 'bodega';
    }

    $ubicacionesTabs = UbicacionAlmacen::where('activo', true)
        ->whereIn('tipo', $tiposPermitidos)
        ->get()
        ->keyBy('tipo');

    $ubicacionActual = $ubicacionesTabs->get($tipoActual) ?? $ubicacionesTabs->first();

    if (!$ubicacionActual) {
        abort(500, 'No existen ubicaciones de inventario activas.');
    }

    $tipoActual = $ubicacionActual->tipo;

    $query = Stock::select(
            'producto_id',
            DB::raw('SUM(cantidad) as cantidad_total'),
            DB::raw('COUNT(DISTINCT lote_id) as lotes_count')
        )
        ->with('producto')
        ->where('ubicacion_id', $ubicacionActual->id)
        ->whereHas('producto', fn($q) => $q->where('activo', true));

    $query->when($request->filled('producto_id'), function ($q) use ($request) {
        $q->where('producto_id', $request->producto_id);
    });

    $query->when($request->filled('buscar'), function ($q) use ($request) {
        $termino = $request->buscar;

        $q->where(function ($sub) use ($termino) {
            $sub->whereHas('producto', function ($p) use ($termino) {
                $p->where('nombre', 'ilike', "%{$termino}%")
                    ->orWhere('codigo_interno', 'ilike', "%{$termino}%");
            })
            ->orWhereHas('lote', function ($l) use ($termino) {
                $l->where('numero_lote', 'ilike', "%{$termino}%");
            });
        });
    });

    $stock = $query
        ->groupBy('producto_id')
        ->orderBy('producto_id')
        ->paginate(15)
        ->withQueryString();


    $descuadresPendientes = DescuadreStockControlado::whereIn(
        'estado',
        ['registrado', 'investigado']
    )
    ->get()
    ->keyBy(function ($descuadre) {
        return $descuadre->producto_id . '-' .
               $descuadre->lote_id . '-' .
               $descuadre->ubicacion_id;
    });

    $stockCompleto = Stock::with([
            'producto:id,nombre,es_controlado,codigo_interno',
            'lote:id,numero_lote,fecha_vencimiento,estado',
            'ubicacion:id,nombre,tipo',
        ])
        ->where('cantidad', '>', 0)
        ->get()
        ->map(fn($stock) => [
            'producto_id' => $stock->producto_id,
            'producto_nombre' => $stock->producto?->nombre,
            'producto_codigo' => $stock->producto?->codigo_interno,
            'lote_id' => $stock->lote_id,
            'lote_numero' => $stock->lote?->numero_lote,
            'lote_vencimiento' => $stock->lote?->fecha_vencimiento?->format('Y-m-d'),
            'lote_estado' => $stock->lote?->estado,
            'ubicacion_id' => $stock->ubicacion_id,
            'ubicacion_nombre' => $stock->ubicacion?->nombre,
            'ubicacion_tipo' => $stock->ubicacion?->tipo,
            'cantidad' => (int) $stock->cantidad,
        ]);

    $ubicaciones = UbicacionAlmacen::where('activo', true)->get();

    return view('inventario.index', [
        'stock' => $stock,
        'stockCompleto' => $stockCompleto,
        'productos' => Producto::activos()->orderBy('nombre')->get(),
        'ubicaciones' => UbicacionAlmacen::where('activo', true)->get(),
        'ubicacionesTabs' => $ubicacionesTabs,
        'ubicacionActual' => $ubicacionActual,
        'tipoActual' => $tipoActual,

        'stockTotalUnidades' => Stock::where('ubicacion_id', $ubicacionActual->id)
            ->whereHas('producto', fn($q) => $q->where('activo', true))
            ->sum('cantidad'),

        'stockCriticoCount' => $this->contarProductosStockCritico($ubicacionActual->id),
        'porVencerCount' => $this->contarLotesPorVencer($ubicacionActual->id),
        'vencidosCount' => $this->contarLotesVencidos($ubicacionActual->id),
        'descuadresPendientes' => $descuadresPendientes,
    ]);
}

    // ===================== HELPERS PRIVADOS PARA LAS TARJETAS =====================

    private function contarProductosStockCritico(int $ubicacionId): int
    {
        return Producto::activos()
            ->whereHas('stock', fn($q) => $q->where('ubicacion_id', $ubicacionId))
            ->withSum([
                'stock as stock_total' => fn($q) => $q->where('ubicacion_id', $ubicacionId)
            ], 'cantidad')
            ->get()
            ->filter(fn($p) => (int) $p->stock_total <= $p->stock_critico)
            ->count();
    }

    private function contarLotesPorVencer(int $ubicacionId, int $dias = 30): int
    {
        return Lote::where('estado', 'activo')
            ->withSum([
                'stock as stock_total' => fn($q) => $q->where('ubicacion_id', $ubicacionId)
            ], 'cantidad')
            ->get()
            ->filter(fn($l) =>
                (int) $l->stock_total > 0 &&
                $l->fecha_vencimiento->between(today(), today()->addDays($dias))
            )
            ->count();
    }

    private function contarLotesVencidos(int $ubicacionId): int
    {
        return Lote::withSum([
                'stock as stock_total' => fn($q) => $q->where('ubicacion_id', $ubicacionId)
            ], 'cantidad')
            ->get()
            ->filter(fn($l) =>
                (int) $l->stock_total > 0 &&
                $l->fecha_vencimiento->lt(today())
            )
            ->count();
    }

    // ===================== TRANSFERIR STOCK =====================

    public function transferir(Request $request)
    {
        // Validamos los datos recibidos antes de realizar
        // cualquier modificación en el inventario.
        $validated = $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'lote_id' => 'required|exists:lotes,id',
            'ubicacion_origen_id' => 'required|exists:ubicaciones_almacen,id',
            'ubicacion_destino_id' => 'required|exists:ubicaciones_almacen,id|different:ubicacion_origen_id',
            'cantidad' => 'required|integer|min:1',
            'motivo' => 'required|string|max:255',
        ]);

        // Buscamos las entidades necesarias para realizar
        // la transferencia.
        $producto = Producto::find($validated['producto_id']);
        $lote = Lote::find($validated['lote_id']);
        $origenUbicacion = UbicacionAlmacen::find($validated['ubicacion_origen_id']);
        $destinoUbicacion = UbicacionAlmacen::find($validated['ubicacion_destino_id']);

        // Verificamos que todos los registros existan.
        if (!$producto || !$lote || !$origenUbicacion || !$destinoUbicacion) {
            return back()
                ->withInput()
                ->with('error', 'No fue posible encontrar los datos de la transferencia.');
        }

        // Verificamos que el lote corresponda al producto seleccionado.
        if ((int) $lote->producto_id !== (int) $producto->id) {
            return back()
                ->withInput()
                ->with('error', 'El lote seleccionado no corresponde al producto.');
        }

        // Verificamos que producto, lote y ubicaciones estén activos.
        if (isset($producto->activo) && !$producto->activo) {
            return back()
                ->withInput()
                ->with('error', 'El producto seleccionado está inactivo.');
        }

        if ($lote->estado !== 'activo') {
            return back()
                ->withInput()
                ->with('error', 'El lote seleccionado no está activo.');
        }

        if (isset($origenUbicacion->activo) && !$origenUbicacion->activo) {
            return back()
                ->withInput()
                ->with('error', 'La ubicación de origen está inactiva.');
        }

        if (isset($destinoUbicacion->activo) && !$destinoUbicacion->activo) {
            return back()
                ->withInput()
                ->with('error', 'La ubicación de destino está inactiva.');
        }

        $ubicacionesPermitidas = match ($producto->condicion_almacenamiento) {
            'ambiente' => ['bodega', 'vitrina'],
            'refrigerado' => ['frigorifica', 'vitrina_refrigerada'],
            default => [],
        };

        if (
            !in_array($origenUbicacion->tipo, $ubicacionesPermitidas, true)
            || !in_array($destinoUbicacion->tipo, $ubicacionesPermitidas, true)
            || $origenUbicacion->tipo === $destinoUbicacion->tipo
        ) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    $producto->condicion_almacenamiento === 'refrigerado'
                        ? 'Los productos refrigerados solo pueden trasladarse entre la Cámara Frigorífica y la Vitrina Refrigerada.'
                        : 'Los productos de almacenamiento ambiente solo pueden trasladarse entre la Bodega Central y la Vitrina.'
                );
        }

        try {
            /*
             * La transferencia completa se ejecuta dentro de una
             * transacción.
             *
             * Si la salida o la entrada falla, Laravel realiza
             * rollback y el inventario vuelve a su estado anterior.
             */
            DB::transaction(function () use (
                $producto,
                $lote,
                $origenUbicacion,
                $destinoUbicacion,
                $validated
            ) {
                // Bloquear y comprobar el saldo dentro de la misma transacción.
                $stocks = Stock::where('producto_id', $producto->id)
                    ->where('lote_id', $lote->id)
                    ->whereIn('ubicacion_id', [$origenUbicacion->id, $destinoUbicacion->id])
                    ->orderBy('ubicacion_id')
                    ->lockForUpdate()
                    ->get();
                $stockOrigen = $stocks->firstWhere('ubicacion_id', $origenUbicacion->id);
                if (!$stockOrigen || $stockOrigen->cantidad < $validated['cantidad']) {
                    throw new \RuntimeException('No hay suficiente stock disponible en la ubicación de origen.');
                }

                // Descontamos el stock de la ubicación de origen.
                Stock::registrarSalida(
                    $producto,
                    $lote,
                    $origenUbicacion,
                    $validated['cantidad'],
                    auth()->id(),
                    'transferencia',
                    null,
                    $validated['motivo']
                );

                // Agregamos el mismo stock a la ubicación de destino.
                Stock::registrarEntrada(
                    $producto,
                    $lote,
                    $destinoUbicacion,
                    $validated['cantidad'],
                    auth()->id(),
                    'transferencia',
                    $validated['motivo']
                );
            }, 3);

            return back()->with(
                'success',
                'Transferencia realizada exitosamente.'
            );
        } catch (\Throwable $e) {
            // Si ocurre cualquier error, no se confirma la operación.
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    // ===================== MARCAR COMO NO APTO =====================

    public function marcarNoApto(Request $request)
    {
        $validated = $request->validate([
            'producto_id' => 'required|integer|exists:productos,id',
            'lote_id' => 'required|integer|exists:lotes,id',
            'ubicacion_origen_id' => 'required|integer|exists:ubicaciones_almacen,id',
            'cantidad' => 'required|integer|min:1',
            'motivo' => 'required|in:vencido,deteriorado,envase_danado,contaminado,otro',
            'observacion' => 'nullable|string|max:1000',
        ]);

        $producto = Producto::find($validated['producto_id']);
        $lote = Lote::find($validated['lote_id']);
        $origen = UbicacionAlmacen::find($validated['ubicacion_origen_id']);

        if (!$producto || !$lote || !$origen || (int) $lote->producto_id !== (int) $producto->id) {
            throw ValidationException::withMessages(['lote_id' => 'El lote debe pertenecer al producto seleccionado.']);
        }
        if (!$origen->activo || !in_array($origen->tipo, ['bodega', 'frigorifica', 'vitrina', 'vitrina_refrigerada'], true)) {
            throw ValidationException::withMessages(['ubicacion_origen_id' => 'El origen debe ser una ubicación normal activa; no se permite operar desde cuarentena o canje.']);
        }

        $cuarentena = UbicacionAlmacen::where('tipo', 'cuarentena')->where('activo', true)->first();
        if (!$cuarentena) {
            throw ValidationException::withMessages(['cuarentena' => 'No existe una ubicación de cuarentena activa.']);
        }

        $motivos = [
            'vencido' => 'vencido', 'deteriorado' => 'deteriorado',
            'envase_danado' => 'envase dañado', 'contaminado' => 'contaminado', 'otro' => 'otro',
        ];
        $motivo = 'Producto marcado como no apto: '.$motivos[$validated['motivo']];
        $observacion = trim($validated['observacion'] ?? '');
        if ($observacion !== '') $motivo .= ' - '.$observacion;

        try {
            // No exigir lote activo: también se retiran existencias vencidas o bloqueadas.
            DB::transaction(function () use ($producto, $lote, $origen, $cuarentena, $validated, $motivo) {
                $stocks = Stock::where('producto_id', $producto->id)
                    ->where('lote_id', $lote->id)
                    ->whereIn('ubicacion_id', [$origen->id, $cuarentena->id])
                    ->orderBy('ubicacion_id')->lockForUpdate()->get();
                $stockOrigen = $stocks->firstWhere('ubicacion_id', $origen->id);
                if (!$stockOrigen || $stockOrigen->cantidad < $validated['cantidad']) {
                    throw ValidationException::withMessages(['cantidad' => 'La cantidad supera el stock disponible en la ubicación de origen.']);
                }

                Stock::registrarSalida($producto, $lote, $origen, $validated['cantidad'],
                    auth()->id(), 'transferencia', 'no_apto', $motivo);
                Stock::registrarEntrada($producto, $lote, $cuarentena, $validated['cantidad'],
                    auth()->id(), 'no_apto', $motivo);
            }, 3);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'No fue posible trasladar el stock a cuarentena. No se confirmó la operación.');
        }

        return back()->with('success', 'Producto marcado como no apto y trasladado a cuarentena correctamente.');
    }

        // ===================== AJUSTE DE INVENTARIO =====================

    public function ajuste(Request $request)
    {
        $validated = $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'lote_id' => 'required|exists:lotes,id',
            'ubicacion_id' => 'required|exists:ubicaciones_almacen,id',
            'diferencia' => 'required|integer|not_in:0',
            'motivo' => 'required|string|max:255',
        ]);

        $producto = Producto::find($validated['producto_id']);
        $lote = Lote::find($validated['lote_id']);
        $ubicacion = UbicacionAlmacen::find($validated['ubicacion_id']);

        if (!$producto || !$lote || !$ubicacion) {
            return back()
                ->withInput()
                ->with('error', 'No fue posible encontrar los datos del ajuste.');
        }

        if ((int) $lote->producto_id !== (int) $producto->id) {
            return back()
                ->withInput()
                ->with('error', 'El lote seleccionado no corresponde al producto.');
        }

        if (isset($producto->activo) && !$producto->activo) {
            return back()
                ->withInput()
                ->with('error', 'El producto seleccionado está inactivo.');
        }

        if ($lote->estado !== 'activo') {
            return back()
                ->withInput()
                ->with('error', 'El lote seleccionado no está activo.');
        }

        if (isset($ubicacion->activo) && !$ubicacion->activo) {
            return back()
                ->withInput()
                ->with('error', 'La ubicación seleccionada está inactiva.');
        }

        // =========================================================
        // PRODUCTO CONTROLADO (ISP): no se toca stock directamente.
        // Se registra un descuadre para que el Químico Farmacéutico
        // investigue y apruebe antes de alterar el libro oficial.
        // =========================================================
        if ($producto->es_controlado) {
            try {
                DB::transaction(function () use ($producto, $lote, $ubicacion, $validated) {

                    $cantidadEsperada = Stock::where('producto_id', $producto->id)
                        ->where('lote_id', $lote->id)
                        ->where('ubicacion_id', $ubicacion->id)
                        ->sum('cantidad');

                    $cantidadContada =
                        $cantidadEsperada + $validated['diferencia'];

                    if ($cantidadContada < 0) {
                        throw new \Exception(
                            'La cantidad contada no puede ser negativa.'
                        );
                    }

                    $pendiente = DescuadreStockControlado::where('producto_id', $producto->id)
                        ->where('lote_id', $lote->id)
                        ->where('ubicacion_id', $ubicacion->id)
                        ->whereIn('estado', ['registrado', 'investigado'])
                        ->exists();

                    if ($pendiente) {
                        throw new \Exception(
                            'Ya existe un descuadre pendiente para este producto, lote y ubicación.'
                        );
                    }

                    DescuadreStockControlado::create([
                        'producto_id' => $producto->id,
                        'lote_id' => $lote->id,
                        'ubicacion_id' => $ubicacion->id,

                        'cantidad_esperada' => $cantidadEsperada,
                        'cantidad_contada' => $cantidadContada,
                        'diferencia' => $validated['diferencia'],

                        'fecha_inventario' => now(),
                        'usuario_id' => auth()->id(),

                        'estado' => 'registrado',
                        'explicacion' => $validated['motivo'],
                    ]);
                });

                return back()->with(
                    'info',
                    'Solicitud de ajuste registrada correctamente. Al tratarse de un producto controlado, el cambio quedó pendiente de revisión y aprobación por el Químico Farmacéutico.'
                );

            } catch (\Throwable $e) {
                return back()
                    ->withInput()
                    ->with('error', $e->getMessage());
            }
        }

        // =========================================================
        // PRODUCTO NO CONTROLADO: ajuste directo (comportamiento
        // original, sin cambios).
        // =========================================================
        try {
            DB::transaction(function () use ($producto, $lote, $ubicacion, $validated) {
                if ($validated['diferencia'] > 0) {
                    Stock::registrarEntrada(
                        $producto,
                        $lote,
                        $ubicacion,
                        $validated['diferencia'],
                        auth()->id(),
                        'ajuste',
                        "Ajuste: {$validated['motivo']}"
                    );
                } else {
                    Stock::registrarSalida(
                        $producto,
                        $lote,
                        $ubicacion,
                        abs($validated['diferencia']),
                        auth()->id(),
                        'ajuste',
                        null,
                        "Ajuste: {$validated['motivo']}"
                    );
                }
            });

            return back()->with(
                    'success',
                    'Ajuste de stock realizado correctamente.'
                );

        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    // ===================== STOCK POR UBICACIÓN =====================

    public function stockPorUbicacion(Producto $producto)
    {
        // Obtiene el stock del producto separado por ubicación y lote.
        $detalles = Stock::where('producto_id', $producto->id)
            ->with('ubicacion', 'lote')
            ->get();

        return response()->json([
            'data' => $detalles,
        ]);
    }

        // ===================== PRÓXIMOS A VENCER (FEFO) =====================

    public function proximosAVencer(Request $request)
    {
        // Ventana de días configurable desde el filtro del formulario,
        // 60 días por defecto si no se especifica nada.
        $dias = (int) $request->get('dias', 60);

        $lotes = Lote::with(['producto', 'stock.ubicacion'])
            ->whereHas('stock', fn($query) => $query
                ->enUbicacionesComerciales()
                ->where('cantidad', '>', 0))
            ->withSum(['stock as stock_comercial' => fn($query) => $query->enUbicacionesComerciales()], 'cantidad')
            // Orden FEFO real: el que vence primero aparece primero.
            ->orderBy('fecha_vencimiento')
            ->get()
            ->filter(function ($lote) use ($dias) {
                // La opción cero muestra solo vencidos; ventanas mayores incluyen atrasados.
                if ($dias === 0) {
                    return (int) $lote->stock_comercial > 0
                        && $lote->fecha_vencimiento->lt(today());
                }

                return (int) $lote->stock_comercial > 0
                    && $lote->fecha_vencimiento->lte(today()->addDays($dias));
            })
            ->each(function ($lote) {
                $tiposCompatibles = match ($lote->producto?->condicion_almacenamiento) {
                    'ambiente' => ['bodega', 'vitrina'],
                    'refrigerado' => ['frigorifica', 'vitrina_refrigerada'],
                    default => [],
                };

                $lote->stock_para_canje = $lote->stock
                    ->filter(fn($stock) => $stock->cantidad > 0
                        && $stock->ubicacion?->activo
                        && in_array($stock->ubicacion->tipo, $tiposCompatibles, true))
                    ->sum('cantidad');
            });

        $stockCompleto = Stock::with([
                'producto:id,nombre,es_controlado,codigo_interno',
                'lote:id,numero_lote,fecha_vencimiento,estado',
                'ubicacion:id,nombre,tipo',
            ])
            ->where('cantidad', '>', 0)
            ->get()
            ->map(fn($stock) => [
                'producto_id' => $stock->producto_id,
                'producto_nombre' => $stock->producto?->nombre,
                'producto_codigo' => $stock->producto?->codigo_interno,
                'lote_id' => $stock->lote_id,
                'lote_numero' => $stock->lote?->numero_lote,
                'lote_vencimiento' => $stock->lote?->fecha_vencimiento?->format('Y-m-d'),
                'lote_estado' => $stock->lote?->estado,
                'ubicacion_id' => $stock->ubicacion_id,
                'ubicacion_nombre' => $stock->ubicacion?->nombre,
                'ubicacion_tipo' => $stock->ubicacion?->tipo,
                'cantidad' => (int) $stock->cantidad,
            ]);

        $ubicaciones = UbicacionAlmacen::where('activo', true)->get();

        return view('inventario.proximos-vencer', compact('lotes', 'dias'));
    }

        // ===================== ALERTAS DE STOCK =====================

        public function alertas(Request $request)
        {
            // NUEVO: ventana de vencimiento configurable (30, 60 o 90 días)
            $diasPermitidos = [30, 60, 90];
            $diasVencimiento = (int) $request->get('dias', 30);
            if (!in_array($diasVencimiento, $diasPermitidos, true)) {
                $diasVencimiento = 30;
            }

            $stockUtilizable = Producto::queryStockUtilizablePorProducto();

            $productos = Producto::activos()
                ->leftJoinSub($stockUtilizable, 'existencias_utilizables', function ($join) {
                    $join->on('productos.id', '=', 'existencias_utilizables.producto_id');
                })
                ->select('productos.*')
                ->selectRaw('COALESCE(existencias_utilizables.stock_utilizable, 0) as stock_utilizable')
                ->get();

            $stockCritico = $productos->filter(
                fn($p) => (int) $p->stock_utilizable <= $p->stock_critico
            );

            $stockBajo = $productos->filter(
                fn($p) => (int) $p->stock_utilizable > $p->stock_critico
                    && (int) $p->stock_utilizable <= $p->stock_minimo
            );

            // Las alertas comerciales excluyen cantidades en cuarentena y canje.
            $lotesConStock = Lote::where('estado', 'activo')
                ->with('producto')
                ->whereHas('stock', fn($query) => $query
                    ->enUbicacionesComerciales()
                    ->where('cantidad', '>', 0))
                ->withSum(['stock as stock_comercial' => fn($query) => $query->enUbicacionesComerciales()], 'cantidad')
                ->get();

            // MODIFICADO: usa la ventana configurable en lugar del 30 hardcodeado
            $porVencer = $lotesConStock->filter(
                fn($l) => $l->fecha_vencimiento->between(today(), today()->addDays($diasVencimiento))
            );

            $vencidos = $lotesConStock->filter(
                fn($l) => $l->fecha_vencimiento->lt(today())
            );

            return view('inventario.alertas', compact(
                'stockCritico',
                'stockBajo',
                'porVencer',
                'vencidos',
                'diasVencimiento',
                'diasPermitidos'
           ));
        }


        // ===================== HISTORIAL DE MOVIMIENTOS (KARDEX) =====================

    public function historial(Request $request)
    {
        $query = MovimientoStock::with(['producto', 'lote', 'ubicacion', 'usuario'])
            ->latest(); // más reciente primero

        // Cada filtro se aplica SOLO si el usuario lo llenó (when() evita
        // condiciones vacías del tipo where('producto_id', null)).
        $query->when($request->filled('producto_id'), function ($q) use ($request) {
            $q->where('producto_id', $request->producto_id);
        });

        $query->when($request->filled('ubicacion_id'), function ($q) use ($request) {
            $q->where('ubicacion_id', $request->ubicacion_id);
        });

        $query->when($request->filled('tipo_movimiento'), function ($q) use ($request) {
            $q->where('tipo_movimiento', $request->tipo_movimiento);
        });

        $query->when($request->filled('fecha_desde'), function ($q) use ($request) {
            $q->whereDate('created_at', '>=', $request->fecha_desde);
        });

        $query->when($request->filled('fecha_hasta'), function ($q) use ($request) {
            $q->whereDate('created_at', '<=', $request->fecha_hasta);
        });

        // withQueryString() mantiene los filtros activos al cambiar de página.
        $movimientos = $query->paginate(20)->withQueryString();

        $productos = Producto::activos()->orderBy('nombre')->get();
        $ubicaciones = UbicacionAlmacen::where('activo', true)->get();

        return view('inventario.historial', compact('movimientos', 'productos', 'ubicaciones'));
    }

    public function mostrarTransferir()
{
    $productos = Producto::activos()
        ->orderBy('nombre')
        ->get();

    $lotes = Lote::where('estado', 'activo')
        ->orderBy('numero_lote')
        ->get();

    $ubicaciones = UbicacionAlmacen::where('activo', true)
        ->whereIn('tipo', [
            'bodega',
            'frigorifica',
            'vitrina',
            'vitrina_refrigerada',
        ])
        ->orderBy('nombre')
        ->get();

    $stock = Stock::where('cantidad', '>', 0)->get();

    return view('inventario.transferir', compact(
        'productos',
        'lotes',
        'ubicaciones',
        'stock'
    ));
}

    public function mostrarAjustar()
    {
        $productos = Producto::activos()
            ->orderBy('nombre')
            ->get();

        $lotes = Lote::where('estado', 'activo')
            ->whereHas('producto', function ($query) {
                $query->where('activo', true);
            })
            ->orderBy('numero_lote')
            ->get();

        $ubicaciones = UbicacionAlmacen::where('activo', true)
            ->orderBy('nombre')
            ->get();

        return view('inventario.ajustar', compact(
            'productos',
            'lotes',
            'ubicaciones'
        ));
    }

    // ===================== MOVIMIENTO DE LOTE VENCIDO A CUARENTENA =====================

    public function moverLoteVencidoNoApto(Lote $lote)
    {
        if ($lote->fecha_vencimiento->gte(today())) {
            throw ValidationException::withMessages([
                'lote_id' => 'Solo se pueden mover lotes vencidos.',
            ]);
        }

        $producto = $lote->producto;
        if (!$producto) {
            throw ValidationException::withMessages([
                'lote_id' => 'El lote no tiene un producto asociado.',
            ]);
        }

        $cuarentena = UbicacionAlmacen::where('tipo', 'cuarentena')
            ->where('activo', true)
            ->first();

        if (!$cuarentena) {
            throw ValidationException::withMessages([
                'cuarentena' => 'No existe una ubicación de cuarentena activa.',
            ]);
        }

        try {
            DB::transaction(function () use ($lote, $producto, $cuarentena) {
                $stocks = Stock::with('ubicacion')
                    ->where('lote_id', $lote->id)
                    ->where('cantidad', '>', 0)
                    ->whereHas('ubicacion', fn($query) => $query
                        ->whereIn('tipo', ['bodega', 'frigorifica', 'vitrina', 'vitrina_refrigerada'])
                        ->where('activo', true))
                    ->orderBy('ubicacion_id')
                    ->lockForUpdate()
                    ->get();

                if ($stocks->isEmpty()) {
                    throw ValidationException::withMessages([
                        'cantidad' => 'El lote no tiene stock comercial disponible.',
                    ]);
                }

                $motivo = 'Producto vencido marcado como no apto y trasladado a cuarentena.';

                foreach ($stocks as $stockOrigen) {
                    $cantidad = (int) $stockOrigen->cantidad;
                    if ($cantidad <= 0) {
                        continue;
                    }

                    Stock::registrarSalida(
                        $producto,
                        $lote,
                        $stockOrigen->ubicacion,
                        $cantidad,
                        auth()->id(),
                        'transferencia',
                        'no_apto',
                        $motivo
                    );

                    Stock::registrarEntrada(
                        $producto,
                        $lote,
                        $cuarentena,
                        $cantidad,
                        auth()->id(),
                        'no_apto',
                        $motivo
                    );
                }

                $lote->update(['estado' => 'vencido']);
            }, 3);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'No fue posible mover el lote vencido a no aptos. No se confirmó la operación.'
            );
        }

        return back()->with('success', 'Lote vencido trasladado completamente a cuarentena.');
    }
}
