@include('errors._template', [
    'codigo' => 429,
    'icono' => 'bi-speedometer',
    'colorIcono' => 'warning',
    'titulo' => 'Demasiadas solicitudes',
    'descripcion' => 'Has hecho demasiadas solicitudes en poco tiempo. Espera un momento e intenta nuevamente.',
])
