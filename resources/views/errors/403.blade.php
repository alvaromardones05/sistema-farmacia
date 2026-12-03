@include('errors._template', [
    'codigo' => 403,
    'icono' => 'bi-shield-x',
    'colorIcono' => 'danger',
    'titulo' => 'Acceso denegado',
    'descripcion' => 'No tienes permisos para acceder a esta sección. Si crees que es un error, contacta al administrador.',
])
