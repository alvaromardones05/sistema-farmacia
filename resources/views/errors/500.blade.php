@include('errors._template', [
    'codigo' => 500,
    'icono' => 'bi-x-octagon',
    'colorIcono' => 'danger',
    'titulo' => 'Error del servidor',
    'descripcion' => 'Ocurrió un problema interno en el servidor. Si el problema persiste, contacta al administrador.',
])
