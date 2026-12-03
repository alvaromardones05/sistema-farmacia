<style>
    .inventario-modulo .card {
        border-radius: 0.75rem;
        overflow: hidden;
    }

    .inventario-modulo .card-header {
        font-weight: 600;
        letter-spacing: 0.02em;
        border-bottom: none;
    }

    .inventario-modulo .card-footer {
        border-top: 1px solid var(--border);
    }

    .inventario-modulo table thead th {
        text-transform: uppercase;
        font-size: 0.72rem;
        letter-spacing: 0.04em;
        color: var(--text-muted);
        border-bottom: 2px solid var(--border);
        white-space: nowrap;
    }

    .inventario-modulo table tbody tr {
        transition: background-color 0.15s ease-in-out;
    }

    .inventario-modulo table tbody tr:hover {
        background-color: var(--surface-2);
    }

    .inventario-modulo table td,
    .inventario-modulo table th {
        vertical-align: middle;
    }


    /* Fila separadora de producto */

    .inventario-modulo tr.table-light td {
        background-color: var(--surface-3) !important;
        font-size: 0.92rem;
    }


    /* =========================================================
       BADGES
       ========================================================= */

    .inventario-modulo .badge {
        font-weight: 500;
        padding: 0.42em 0.7em;
        border-radius: 0.5rem;
    }


    /* =========================================================
       BOTONES
       ========================================================= */

    .inventario-modulo .accesos-rapidos .btn {
        border-radius: 2rem;
        font-size: 0.85rem;
        font-weight: 500;
    }

    .inventario-modulo .btn-sm {
        border-radius: 0.5rem;
    }


    /* =========================================================
       FORMULARIOS DE FILTRO
       ========================================================= */

    .inventario-modulo form .form-label {
        font-size: 0.78rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: var(--text-2);
        margin-bottom: 0.3rem;
    }





    /* =========================================================
       ALERTAS
       ========================================================= */

    .inventario-modulo .alert {
        border-radius: 0.75rem;
        border: none;
        border-left: 4px solid currentColor;
    }


    /* =========================================================
       SUBTÍTULO
       ========================================================= */

    .inventario-modulo .texto-subtitulo {
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 0.05em;
    }


    /* =========================================================
       RESPONSIVE
       ========================================================= */



    /* =========================================================
   TARJETAS DE RESUMEN — mejoradas
   ========================================================= */

.inventario-modulo .tarjeta-resumen {
    transition: transform 0.15s ease-in-out,
                box-shadow 0.15s ease-in-out;
}

.inventario-modulo .tarjeta-resumen .card-body {
    padding: 1rem 1.15rem;
}

.inventario-modulo .tarjeta-icon {
    width: 42px;
    height: 42px;
    border-radius: 0.65rem;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.15rem;
    flex-shrink: 0;
}

.inventario-modulo .tarjeta-resumen .etiqueta {
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    color: var(--text-muted);
    margin-bottom: 0.15rem;
}

.inventario-modulo .tarjeta-resumen .valor {
    font-size: 1.4rem;
    font-weight: 700;
    line-height: 1.1;
}

.inventario-modulo .tarjeta-clickable {
    cursor: pointer;
}

.inventario-modulo .tarjeta-clickable:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
}


/* =========================================================
   BOTONES DE OPERACIÓN — más grandes y claros
   ========================================================= */

.inventario-modulo .btn-operacion {
    padding: 0.65rem 1.35rem;
    font-weight: 600;
    font-size: 0.92rem;
    border-radius: 0.6rem;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
}

/* Ajustar: tono ámbar suave para no competir con el azul principal */
.inventario-modulo .btn-operacion-ajuste {
    background-color: var(--warning-soft);
    border: 1px solid var(--warning);
    color: var(--bs-warning-text-emphasis);
}

.inventario-modulo .btn-operacion-ajuste:hover {
    background-color: var(--warning-soft);
    border-color: var(--warning);
    color: var(--bs-warning-text-emphasis);
}


/* =========================================================
   TABLA DE STOCK — más legible
   ========================================================= */

.inventario-modulo .tabla-stock thead th {
    background-color: var(--surface-2);
}

.inventario-modulo .tabla-stock tbody td {
    padding-top: 0.9rem;
    padding-bottom: 0.9rem;
}

/* Celda producto: nombre + código apilados */
.inventario-modulo .producto-cell {
    display: flex;
    flex-direction: column;
    line-height: 1.2;
}

.inventario-modulo .producto-nombre {
    font-weight: 600;
    color: var(--text);
}

.inventario-modulo .producto-codigo {
    font-size: 0.78rem;
    color: var(--text-muted);
    margin-top: 0.15rem;
}

/* Chip de lote */
.inventario-modulo .lote-chip {
    display: inline-flex;
    align-items: center;
    background: var(--surface-3);
    color: var(--text-2);
    padding: 0.25rem 0.6rem;
    border-radius: 0.4rem;
    font-size: 0.78rem;
    font-weight: 500;
    font-family: 'SFMono-Regular', Consolas, monospace;
}

/* Ubicación con ícono */
.inventario-modulo .ubicacion-cell {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    color: var(--text-2);
}

.inventario-modulo .ubicacion-cell i {
    color: var(--text-muted);
    font-size: 0.85rem;
}

/* Cantidad */
.inventario-modulo .cantidad-valor {
    font-weight: 700;
    font-size: 1rem;
    color: var(--text);
}

.inventario-modulo .cantidad-unidad {
    font-size: 0.72rem;
    color: var(--text-muted);
    margin-left: 0.2rem;
}

/* Badges de estado más compactos */
.inventario-modulo .tabla-stock .badge {
    font-size: 0.72rem;
    padding: 0.35em 0.75em;
    border-radius: 0.45rem;
    min-width: 70px;
}


/* =====================================================
   EVITAR SALTOS DE DISEÑO (LAYOUT SHIFT)
   ====================================================== */

/* 1. Evitar que los iconos empujen el texto cuando carga la fuente */
.bi::before {
    display: inline-block;
    width: 1em;
    text-align: center;
}

.nav-tabs {
    min-height: 42px;
}

.tabla-stock {
    width: 100%;
}

.pagination svg {
    width: 16px !important;
    height: 16px !important;
}

.cantidad-valor,
.tabla-stock td {
    font-variant-numeric: tabular-nums;
}

.inventario-modulo .tabla-stock {
    table-layout: fixed;
}

.inventario-modulo .tabla-stock th:nth-child(1) { width: 38%; }  /* Producto  */
.inventario-modulo .tabla-stock th:nth-child(2) { width: 10%; }  /* Lotes     */
.inventario-modulo .tabla-stock th:nth-child(3) { width: 12%; }  /* Stock     */
.inventario-modulo .tabla-stock th:nth-child(4) { width: 18%; }  /* Estado    */
.inventario-modulo .tabla-stock th:nth-child(5) { width: 22%; }  /* Acciones  */

/* Forzar que la celda de acciones no colapse ni cambie de alto */
.inventario-modulo .tabla-stock td:last-child {
    white-space: nowrap;
}


/* ==========================================
   LISTADO DE INVENTARIO - TARJETAS
========================================== */

.inventario-item {
    border-radius: 12px;
    transition: box-shadow .2s ease, transform .2s ease;
}

.inventario-item:hover {
    box-shadow: 0 .35rem 1rem rgba(0, 0, 0, .08) !important;
}

.inventario-item .card-body {
    padding: 1.15rem 1.25rem;
}

.inventario-item-contenido {
    display: grid;
    grid-template-columns:
        minmax(220px, 1.15fr)
        minmax(280px, 1.2fr)
        minmax(350px, 1.5fr);
    align-items: center;
    gap: 1.5rem;
}

/* Producto */

.inventario-producto {
    min-width: 0;
}

.inventario-producto-icon {
    width: 42px;
    height: 42px;
    min-width: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: var(--bs-primary-bg-subtle);
    color: var(--bs-primary);
    font-size: 1.25rem;
}

.inventario-producto-nombre {
    font-size: .95rem;
    font-weight: 600;
    line-height: 1.35;
    overflow-wrap: anywhere;
}

.inventario-producto-detalle {
    font-size: .78rem;
    color: var(--bs-secondary-color);
    line-height: 1.5;
}

/* Métricas */

.inventario-metricas {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: .75rem;
    padding: .25rem 0;
}

.inventario-metrica {
    display: flex;
    flex-direction: column;
    min-width: 0;
    gap: .15rem;
}

.inventario-metrica-label {
    font-size: .75rem;
    color: var(--bs-secondary-color);
    line-height: 1.3;
}

.inventario-metrica-valor {
    font-size: 1.5rem;
    font-weight: 650;
    line-height: 1.3;
    font-variant-numeric: tabular-nums;
}

.inventario-metrica-ubicacion {
    font-size: .95rem;
    font-weight: 600;
    line-height: 1.8rem;
    overflow-wrap: anywhere;
}

.inventario-metrica small {
    font-size: .72rem;
    color: var(--bs-secondary-color);
}

/* Acciones */

.inventario-acciones {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: .5rem;
}

.inventario-acciones .btn {
    white-space: nowrap;
}

/* ==========================================
   RESPONSIVE
========================================== */

@media (max-width: 1199.98px) {
    .inventario-item-contenido {
        grid-template-columns: minmax(200px, 1fr) minmax(260px, 1.2fr);
        gap: 1.25rem;
    }

    .inventario-acciones {
        grid-column: 1 / -1;
        justify-content: flex-end;
        padding-top: .9rem;
        border-top: 1px solid var(--bs-border-color);
    }
}

@media (max-width: 575.98px) {
    .inventario-item .card-body {
        padding: 1rem;
    }

    .inventario-item-contenido {
        grid-template-columns: 1fr;
        gap: 1rem;
    }

    .inventario-metricas {
        padding: .85rem 0;
        border-top: 1px solid var(--bs-border-color);
        border-bottom: 1px solid var(--bs-border-color);
    }

    .inventario-acciones {
        grid-column: auto;
        justify-content: flex-start;
        border-top: 0;
        padding-top: 0;
    }

    .inventario-acciones .btn {
        flex: 1 1 auto;
    }
}


/* ==========================================
   INVENTARIO - GRID DE PRODUCTOS
========================================== */

.inventario-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
}

.inventario-grid-card {
    min-width: 0;
    padding: 15px;
    display: flex;
    flex-direction: column;
    background: var(--bs-body-bg);
    border: 1px solid var(--bs-border-color);
    border-radius: 12px;
    transition: border-color .2s, box-shadow .2s;
}

.inventario-grid-card:hover {
    border-color: var(--bs-primary-border-subtle);
    box-shadow: 0 4px 14px rgba(0, 0, 0, .06);
}

/* Encabezado */

.inventario-grid-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 12px;
}

.inventario-grid-icon {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    background: var(--bs-primary-bg-subtle);
    color: var(--bs-primary);
    font-size: 19px;
    flex-shrink: 0;
}

/* Producto */

.inventario-grid-producto {
    min-height: 78px;
}

.inventario-grid-producto h6 {
    font-size: .9rem;
    font-weight: 650;
    line-height: 1.4;
    margin-bottom: 4px;
    overflow-wrap: anywhere;
}

.inventario-grid-producto div,
.inventario-grid-producto small {
    display: block;
    font-size: .75rem;
    color: var(--bs-secondary-color);
}

/* Indicadores */

.inventario-grid-info {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    padding: 12px 0;
    margin-top: 8px;
    border-top: 1px solid var(--bs-border-color);
    border-bottom: 1px solid var(--bs-border-color);
}

.inventario-grid-info div {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.inventario-grid-info span {
    font-size: .72rem;
    color: var(--bs-secondary-color);
}

.inventario-grid-info strong {
    font-size: 1.45rem;
    line-height: 1.3;
    font-weight: 700;
    font-variant-numeric: tabular-nums;
}

.inventario-grid-info small {
    font-size: .7rem;
    color: var(--bs-secondary-color);
}

/* Ubicación */

.inventario-grid-ubicacion {
    padding: 9px 0;
    font-size: .77rem;
    color: var(--bs-secondary-color);
}

/* Acciones */

.inventario-grid-actions {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-top: auto;
    padding-top: 10px;
    border-top: 1px solid var(--bs-border-color);
}

.inventario-grid-actions .btn {
    width: 100%;
    white-space: normal;
    text-align: center;
}

/* Sin resultados */

.inventario-grid-empty {
    grid-column: 1 / -1;
    padding: 45px 20px;
    text-align: center;
    background: var(--bs-body-bg);
    border: 1px solid var(--bs-border-color);
    border-radius: 12px;
}

.inventario-grid-empty > i {
    font-size: 2.5rem;
    color: var(--bs-secondary-color);
}

.inventario-grid-empty p {
    color: var(--bs-secondary-color);
    font-size: .85rem;
}

/* Responsive */

@media (min-width: 1600px) {
    .inventario-grid {
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }
}

@media (max-width: 1199.98px) {
    .inventario-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 575.98px) {
    .inventario-grid {
        grid-template-columns: 1fr;
    }
}

</style>
