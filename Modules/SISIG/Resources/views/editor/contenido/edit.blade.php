@include('sisig::admin.ContenidoModulo', [
    'routePrefix' => 'sisig.editor',
    'modulos' => $modulos,
    'moduloSeleccionado' => $moduloSeleccionado,
    'contenidoSeleccionado' => $contenidoSeleccionado ?? null
])
