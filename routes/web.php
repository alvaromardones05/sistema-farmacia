<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\Web\UsuarioController;
use App\Http\Controllers\LoteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\CanjeController;
use App\Http\Controllers\AperturaCajaController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\OrdenCompraController;
use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\RecepcionMercaderiaController;
use App\Http\Controllers\DescuadreStockControladoController;
use App\Http\Controllers\ConvenioController;
use App\Http\Controllers\RecetaController;
use App\Http\Controllers\MedicoController;
use App\Http\Controllers\NotificacionController;
use App\Http\Controllers\PromocionController;


// Página principal
Route::get('/', function () {
    return redirect()->route('login');
})->name('home');


// =====================================================
// RUTAS PROTEGIDAS
// =====================================================

Route::middleware(['auth', 'verified'])->group(function () {

    Route::middleware('permission:gestionar_recetas')->group(function () {
        Route::get('/recetas', [RecetaController::class, 'index'])->name('recetas.index');
        Route::get('/recetas/crear', [RecetaController::class, 'create'])->name('recetas.create');
        Route::post('/recetas', [RecetaController::class, 'store'])->name('recetas.store');
        Route::get('/recetas/{receta}', [RecetaController::class, 'show'])->whereNumber('receta')->name('recetas.show');
        Route::get('/recetas/{receta}/archivo', [RecetaController::class, 'archivo'])->whereNumber('receta')->name('recetas.archivo');
        Route::get('/medicos/crear', [MedicoController::class, 'create'])->name('medicos.create');
        Route::post('/medicos', [MedicoController::class, 'store'])->name('medicos.store');

        Route::middleware(['role:Químico Farmacéutico', 'permission:validar_recetas'])->group(function () {
            Route::post('/recetas/{receta}/aprobar', [RecetaController::class, 'aprobar'])->whereNumber('receta')->name('recetas.aprobar');
            Route::post('/recetas/{receta}/rechazar', [RecetaController::class, 'rechazar'])->whereNumber('receta')->name('recetas.rechazar');
        });
    });

    // =================================================
    // DASHBOARD
    // =================================================

    // Todos los usuarios autenticados pueden acceder
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    //Noificaciones dashbard
    Route::get('/dashboard/kpis', [DashboardController::class, 'kpis'])->name('dashboard.kpis');
    Route::get('/notificaciones', [NotificacionController::class, 'index'])->name('notificaciones.index');
    Route::get('/notificaciones/{id}/abrir', [NotificacionController::class, 'abrir'])->name('notificaciones.abrir');
    Route::post('/notificaciones/leer-todas', [NotificacionController::class, 'leerTodas'])->name('notificaciones.leer-todas');


    // =================================================
    // PERFIL
    // =================================================

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    // =================================================
    // QUÍMICO + TÉCNICO FARMACÉUTICO
    // PRODUCTOS - LOTES - VENTAS
    // =================================================

    Route::middleware([
        'role:Químico Farmacéutico|Técnico Farmacéutico'
    ])->group(function () {

        // PRODUCTOS
        Route::resource('productos', ProductoController::class);

        // LOTES
        Route::resource('lotes', LoteController::class);

        // VENTAS
        Route::resource('ventas', VentaController::class)->except(['create']);
    });


    // =================================================
    // ADMINISTRADOR
    // USUARIOS
    // =================================================

    Route::middleware('role:Administrador')->group(function () {

        Route::resource('usuarios', UsuarioController::class);
    });



    // =================================================
    // VENTAS
    // Técnico + Químico
    // =================================================

    Route::middleware('role:Químico Farmacéutico|Técnico Farmacéutico')->group(function () {

        Route::get('/ventas', [VentaController::class, 'index'])
            ->name('ventas.index');

        Route::get('/ventas/crear', [VentaController::class, 'create'])
            ->name('ventas.create');

        Route::post('/ventas', [VentaController::class, 'store'])
            ->name('ventas.store');

        Route::get('/ventas/reportes', [VentaController::class, 'reportes'])->name('ventas.reportes');

        Route::get('/ventas/reportes/exportar', [VentaController::class, 'exportarReporte'])->name('ventas.reportes.exportar');

        Route::get('/ventas/{venta}/boleta', [VentaController::class, 'boleta'])
            ->whereNumber('venta')
            ->name('ventas.boleta');

        Route::get('/ventas/{venta}', [VentaController::class, 'show'])
            ->whereNumber('venta')
            ->name('ventas.show');

        Route::post('/ventas/{venta}/anular', [VentaController::class, 'anular'])
            ->whereNumber('venta')
            ->name('ventas.anular'); });


    Route::middleware('role:Químico Farmacéutico')->group(function () {

        Route::get(
            '/descuadres-controlados',
            [DescuadreStockControladoController::class, 'index']
        )->name('descuadres-controlados.index');

        Route::post(
            '/descuadres-controlados/{descuadre}/aprobar',
            [DescuadreStockControladoController::class, 'aprobar']
        )
            ->whereNumber('descuadre')
            ->name('descuadres-controlados.aprobar');

        Route::post(
            '/descuadres-controlados/{descuadre}/rechazar',
            [DescuadreStockControladoController::class, 'rechazar']
        )
            ->whereNumber('descuadre')
            ->name('descuadres-controlados.rechazar');

    });

    Route::middleware('role:Administrador|Químico Farmacéutico')->group(function () {

        Route::get('/convenios', [ConvenioController::class, 'index'])->name('convenios.index');

        Route::get('/convenios/crear', [ConvenioController::class, 'create'])->name('convenios.create');

        Route::post('/convenios', [ConvenioController::class, 'store'])->name('convenios.store');

        Route::get('/convenios/{convenio}/editar', [ConvenioController::class, 'edit'])
            ->whereNumber('convenio')
            ->name('convenios.edit');

        Route::put('/convenios/{convenio}', [ConvenioController::class, 'update'])
            ->whereNumber('convenio')
            ->name('convenios.update');

        Route::post('/convenios/{convenio}/coberturas',[ConvenioController::class, 'guardarCobertura'])
            ->whereNumber('convenio')
            ->name('convenios.coberturas.store');

        Route::delete('/convenios/{convenio}/coberturas/{cobertura}',[ConvenioController::class, 'eliminarCobertura'])
            ->whereNumber('convenio')
            ->whereNumber('cobertura')
            ->name('convenios.coberturas.destroy');

        Route::get('/promociones', [PromocionController::class, 'index'])->name('promociones.index');
        Route::get('/promociones/crear', [PromocionController::class, 'create'])->name('promociones.create');
        Route::post('/promociones', [PromocionController::class, 'store'])->name('promociones.store');
        Route::get('/promociones/{promocion}/editar', [PromocionController::class, 'edit'])
            ->whereNumber('promocion')->name('promociones.edit');
        Route::put('/promociones/{promocion}', [PromocionController::class, 'update'])
            ->whereNumber('promocion')->name('promociones.update');
        Route::delete('/promociones/{promocion}', [PromocionController::class, 'destroy'])
            ->whereNumber('promocion')->name('promociones.destroy');
    });
});


    // =================================================
    // USUARIOS
    // Solo Administrador
    // =================================================

    Route::middleware('role:Administrador')->group(function () {

        Route::get('/usuarios', [UsuarioController::class, 'index'])
            ->name('usuarios.index');

        Route::get('/usuarios/crear', [UsuarioController::class, 'create'])
            ->name('usuarios.create');

        Route::post('/usuarios', [UsuarioController::class, 'store'])
            ->name('usuarios.store');

        Route::get('/usuarios/{usuario}/editar', [UsuarioController::class, 'edit'])
            ->name('usuarios.edit');

        Route::put('/usuarios/{usuario}', [UsuarioController::class, 'update'])
            ->name('usuarios.update');

        Route::delete('/usuarios/{usuario}', [UsuarioController::class, 'destroy'])
            ->name('usuarios.destroy');

    });

    // LOTES
    Route::middleware('role:Químico Farmacéutico|Técnico Farmacéutico|Bodeguero')->group(function () {

        Route::get('/lotes', [LoteController::class, 'index'])
            ->name('lotes.index');

        Route::get('/lotes/crear', [LoteController::class, 'create'])
            ->name('lotes.create');

        Route::post('/lotes', [LoteController::class, 'store'])
            ->name('lotes.store');

        Route::get('/lotes/{lote}/editar', [LoteController::class, 'edit'])
            ->name('lotes.edit');

        Route::put('/lotes/{lote}', [LoteController::class, 'update'])
            ->name('lotes.update');

        Route::delete('/lotes/{lote}', [LoteController::class, 'destroy'])
            ->name('lotes.destroy');

    });

// Lectura: quien tenga ver_stock (Técnico y Químico, y quien más se agregue después)
Route::middleware('permission:ver_stock')->group(function () {

    Route::get('/inventario', [InventarioController::class, 'index'])
        ->name('inventario.index');

    Route::get('/inventario/{producto}/stock', [InventarioController::class, 'stockPorUbicacion'])
        ->name('inventario.stock');

    Route::get('/inventario/alertas', [InventarioController::class, 'alertas'])
        ->name('inventario.alertas');

    Route::get('/inventario/historial', [InventarioController::class, 'historial'])
        ->name('inventario.historial');

});

Route::get('/inventario/proximos-vencer', [InventarioController::class, 'proximosAVencer'])
    ->middleware('permission:ver_stock|gestionar_stock')
    ->name('inventario.proximos-vencer');

Route::middleware('permission:ver_stock|gestionar_stock')->group(function () {
    Route::get('/inventario/canjes', [CanjeController::class, 'index'])
        ->name('inventario.canjes.index');

    Route::get('/inventario/canjes/{canje}', [CanjeController::class, 'show'])
        ->whereNumber('canje')
        ->name('inventario.canjes.show');
});

Route::middleware('permission:gestionar_stock')->group(function () {
    Route::get('/inventario/canjes/solicitar/{lote}', [CanjeController::class, 'create'])
        ->whereNumber('lote')
        ->name('inventario.canjes.create');

    Route::post('/inventario/canjes/solicitar/{lote}', [CanjeController::class, 'store'])
        ->whereNumber('lote')
        ->name('inventario.canjes.store');
});

Route::middleware('role:Químico Farmacéutico')->group(function () {
    Route::post('/inventario/canjes/{canje}/aprobar', [CanjeController::class, 'aprobar'])
        ->whereNumber('canje')
        ->name('inventario.canjes.aprobar');

    Route::post('/inventario/canjes/{canje}/rechazar', [CanjeController::class, 'rechazar'])
        ->whereNumber('canje')
        ->name('inventario.canjes.rechazar');
});

Route::middleware('permission:gestionar_stock|autorizar_libro_isp')->group(function () {
    Route::post('/inventario/canjes/{canje}/entregas', [CanjeController::class, 'registrarEntrega'])
        ->whereNumber('canje')
        ->name('inventario.canjes.entregas.store');

    Route::post('/inventario/canjes/{canje}/entregas/{entrega}/devoluciones', [CanjeController::class, 'registrarDevolucion'])
        ->whereNumber('canje')
        ->whereNumber('entrega')
        ->name('inventario.canjes.devoluciones.store');

    Route::post('/inventario/canjes/{canje}/entregas/{entrega}/respuestas', [CanjeController::class, 'registrarRespuestaEntrega'])
        ->whereNumber('canje')
        ->whereNumber('entrega')
        ->name('inventario.canjes.respuestas.store');

    Route::post('/inventario/canjes/{canje}/reposiciones', [CanjeController::class, 'registrarReposicion'])
        ->whereNumber('canje')
        ->name('inventario.canjes.reposiciones.store');

    Route::post('/inventario/canjes/{canje}/cerrar', [CanjeController::class, 'cerrar'])
        ->whereNumber('canje')
        ->name('inventario.canjes.cerrar');

    Route::post('inventario/canjes/{canje}/saldo', [CanjeController::class, 'cerrarSaldo'])
        ->name('inventario.canjes.saldo');
});

// Escritura: quien tenga gestionar_stock (Técnico)
Route::middleware('permission:gestionar_stock')->group(function () {

    Route::post('/inventario/marcar-no-apto', [InventarioController::class, 'marcarNoApto'])
        ->name('inventario.marcar-no-apto');

    Route::post('/inventario/transferir', [InventarioController::class, 'transferir'])
        ->name('inventario.transferir');

    Route::get('/inventario/ajustar', [InventarioController::class, 'mostrarAjustar'])
        ->name('inventario.ajustar.form');

    Route::post('/inventario/ajuste', [InventarioController::class, 'ajuste'])
        ->name('inventario.ajuste');

    Route::get('/inventario/transferir', [InventarioController::class, 'mostrarTransferir'])
    ->name('inventario.transferir.form');

});

Route::middleware('permission:cerrar_caja')->group(function () {

    Route::get('/caja', [AperturaCajaController::class, 'index'])
        ->name('caja.index');

    Route::get('/caja/historial', [AperturaCajaController::class, 'historial'])
        ->name('caja.historial');

    Route::post('/caja/abrir', [AperturaCajaController::class, 'abrir'])
        ->name('caja.abrir');

    Route::post('/caja/{apertura}/cerrar', [AperturaCajaController::class, 'cerrar'])
        ->whereNumber('apertura')
        ->name('caja.cerrar');
});


    Route::middleware('permission:gestionar_pacientes')->group(function () {

        Route::get('/pacientes', [PacienteController::class, 'index'])
            ->name('pacientes.index');

        Route::get('/pacientes/crear', [PacienteController::class, 'create'])
            ->name('pacientes.create');

        Route::post('/pacientes', [PacienteController::class, 'store'])
            ->name('pacientes.store');

        Route::get('/pacientes/{paciente}', [PacienteController::class, 'show'])
            ->name('pacientes.show');

});

    // =================================================
    // COMPRAS / RECEPCIONES
    // Técnico + Químico + Bodeguero
    // =================================================

    Route::middleware(['auth', 'verified', 'role:Químico Farmacéutico|Bodeguero'])->group(function () {

        Route::get('/compras', [OrdenCompraController::class, 'index'])
            ->name('compras.index');

        Route::get('/compras/crear', [OrdenCompraController::class, 'create'])
            ->middleware('role:Químico Farmacéutico')
            ->name('compras.create');

        Route::post('/compras', [OrdenCompraController::class, 'store'])
            ->middleware('role:Químico Farmacéutico')
            ->name('compras.store');

        Route::post('/compras/{orden}/cerrar-saldo', [OrdenCompraController::class, 'cerrarSaldo'])
            ->middleware('role:Químico Farmacéutico')
            ->whereNumber('orden')
            ->name('compras.cerrar-saldo');


        Route::post('/compras/recepciones/{recepcion}/aprobar', [RecepcionMercaderiaController::class, 'aprobar'])
            ->whereNumber('recepcion')
            ->name('compras.recepciones.aprobar');

        Route::post('/compras/recepciones/{recepcion}/rechazar', [RecepcionMercaderiaController::class, 'rechazar'])
            ->whereNumber('recepcion')
            ->name('compras.recepciones.rechazar');

        Route::get('/compras/{orden}', [OrdenCompraController::class, 'show'])
            ->whereNumber('orden')
            ->name('compras.show');

        // PROVEEDORES

        Route::middleware('role:Químico Farmacéutico')->group(function () {
            Route::get('/compras/proveedores', [ProveedorController::class, 'index'])
                ->name('compras.proveedores.index');

            Route::get('/compras/proveedores/crear', [ProveedorController::class, 'create'])
                ->name('compras.proveedores.create');

            Route::post('/compras/proveedores', [ProveedorController::class, 'store'])
                ->name('compras.proveedores.store');

            Route::get('/compras/proveedores/{proveedor}/editar', [ProveedorController::class, 'edit'])
                ->name('compras.proveedores.edit');

            Route::put('/compras/proveedores/{proveedor}', [ProveedorController::class, 'update'])
                ->name('compras.proveedores.update');

            Route::patch('/compras/proveedores/{proveedor}/estado', [ProveedorController::class, 'cambiarEstado'])
                ->name('compras.proveedores.estado');
        });

        // Generar PDF de Orden de Compra
            Route::get('/compras/{orden}/pdf', [OrdenCompraController::class, 'pdf'])
                ->whereNumber('orden')
                ->name('compras.pdf');

            // Generar Guía de Despacho (Simulada)
            Route::get('/compras/recepciones/{recepcion}/guia', [RecepcionMercaderiaController::class, 'guia'])
                ->whereNumber('recepcion')
                ->name('compras.recepciones.guia');


                });

    // RECEPCIONES

    Route::middleware(['auth', 'verified', 'role:Químico Farmacéutico|Bodeguero'])->group(function () {
        Route::get('/compras/recepciones', [RecepcionMercaderiaController::class, 'index'])
            ->name('compras.recepciones.index');

        Route::get('/compras/recepciones/{recepcion}', [RecepcionMercaderiaController::class, 'show'])
            ->whereNumber('recepcion')
            ->name('compras.recepciones.show');

        Route::get('/compras/{orden}/recibir', [RecepcionMercaderiaController::class, 'create'])
            ->middleware('role:Bodeguero')
            ->whereNumber('orden')
            ->name('compras.recepciones.create');

        Route::post('/compras/{orden}/recibir', [RecepcionMercaderiaController::class, 'store'])
            ->middleware('role:Bodeguero')
            ->whereNumber('orden')
            ->name('compras.recepciones.store');

        Route::get('/compras/{orden}/acta', [OrdenCompraController::class, 'acta'])
            ->whereNumber('orden')
            ->name('compras.acta');

        Route::get('/compras/{orden}/pdf', [OrdenCompraController::class, 'pdf'])
            ->whereNumber('orden')
            ->name('compras.pdf');

        Route::get('/compras/{orden}/guia', [OrdenCompraController::class, 'guia'])
            ->whereNumber('orden')
            ->name('compras.guia');

        Route::get('/compras/{orden}/acta', [OrdenCompraController::class, 'acta'])
            ->whereNumber('orden')
            ->name('compras.acta');
    });


// Autenticación de Breeze
require __DIR__.'/auth.php';
