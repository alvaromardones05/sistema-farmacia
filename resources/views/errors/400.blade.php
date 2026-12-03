@include('errors._template', [
    'codigo' => 400,
    'icono' => 'bi-exclamation-circle',
    'colorIcono' => 'warning',
    'titulo' => 'Solicitud inválida',
    'descripcion' => 'La solicitud que enviaste no es válida. Verifica los datos e intenta nuevamente.',
])
