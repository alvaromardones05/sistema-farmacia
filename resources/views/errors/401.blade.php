@include('errors._template', [
    'codigo' => 401,
    'icono' => 'bi-shield-lock',
    'colorIcono' => 'warning',
    'titulo' => 'No autenticado',
    'descripcion' => 'Necesitas iniciar sesión para acceder a esta página.',
])
