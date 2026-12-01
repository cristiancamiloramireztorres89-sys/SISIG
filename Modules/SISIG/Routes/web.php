<?php

use Illuminate\Support\Facades\Route;
use Modules\SISIG\Http\Controllers\SISIGController;
use Modules\SISIG\Http\Controllers\Admin\DashboardController;
use Modules\SISIG\Http\Controllers\Admin\GestionUsersController;
use Modules\SISIG\Http\Controllers\Aprendiz\DashboardControllerAprendiz;
use Modules\SISIG\Http\Controllers\Editor\DashboardControllerEditor;
use Modules\SISIG\Http\Controllers\Perfilusers\PerfilusersController;
use Modules\SISIG\Http\Controllers\Editor\ContenidoController;
use Modules\SISIG\Http\Controllers\Editor\CanvasController;
use Modules\SISIG\Http\Middleware\CheckAdminSisig;
use Modules\SISIG\Http\Middleware\CheckEditorSisig;

Route::prefix('sisig')->name('sisig.')->group(function () {
    // Portal Informativo Público
    Route::get('/', [SISIGController::class, 'index'])->name('index');
    Route::get('/desarrolladores', [SISIGController::class, 'desarrolladores'])->name('desarrolladores');

    // Módulo de Administración (Exclusivo admin_sisig) - Protegido por autenticación y RBAC
    Route::prefix('admin')->name('admin.')->middleware(['auth', CheckAdminSisig::class])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/usuarios', [GestionUsersController::class, 'index'])->name('users.index');
        Route::post('/usuarios', [GestionUsersController::class, 'store'])->name('users.store');
        Route::put('/usuarios/{id}', [GestionUsersController::class, 'update'])->name('users.update');
        Route::patch('/usuarios/{id}/estado', [GestionUsersController::class, 'toggleStatus'])->name('users.toggleStatus');
        Route::put('/usuarios/{user}/rol', [GestionUsersController::class, 'updateRole'])->name('users.updateRole');
        Route::get('/usuarios/{id}/detalle', [GestionUsersController::class, 'show'])->name('users.show');
        Route::delete('/usuarios/{id}', [GestionUsersController::class, 'destroy'])->name('users.destroy');
        
        // Gestión de Módulos
        Route::get('/modulos', [\Modules\SISIG\Http\Controllers\Admin\GestionModulosController::class, 'index'])->name('modulos.index');
        Route::post('/modulos', [\Modules\SISIG\Http\Controllers\Admin\GestionModulosController::class, 'store'])->name('modulos.store');
        Route::put('/modulos/{id}', [\Modules\SISIG\Http\Controllers\Admin\GestionModulosController::class, 'update'])->name('modulos.update');
        Route::patch('/modulos/{id}/estado', [\Modules\SISIG\Http\Controllers\Admin\GestionModulosController::class, 'toggleStatus'])->name('modulos.toggleStatus');
        Route::delete('/modulos/{id}', [\Modules\SISIG\Http\Controllers\Admin\GestionModulosController::class, 'destroy'])->name('modulos.destroy');
        Route::get('/modulos/{id}/contenido', [\Modules\SISIG\Http\Controllers\Admin\GestionModulosController::class, 'editContent'])->name('modulos.contenido');
        Route::put('/modulos/{id}/contenido', [\Modules\SISIG\Http\Controllers\Admin\GestionModulosController::class, 'updateContent'])->name('modulos.contenido.update');

        // Gestión de Exámenes (Quizzes)
        Route::get('/examenes', [\Modules\SISIG\Http\Controllers\Admin\GestionExamenesController::class, 'index'])->name('examenes.index');
        Route::post('/examenes', [\Modules\SISIG\Http\Controllers\Admin\GestionExamenesController::class, 'store'])->name('examenes.store');
        Route::put('/examenes/{id}', [\Modules\SISIG\Http\Controllers\Admin\GestionExamenesController::class, 'update'])->name('examenes.update');
        Route::patch('/examenes/{id}/estado', [\Modules\SISIG\Http\Controllers\Admin\GestionExamenesController::class, 'toggleStatus'])->name('examenes.toggleStatus');

        // Gestión de Preguntas de Examen
        Route::get('/examenes/{quiz_id}/preguntas', [\Modules\SISIG\Http\Controllers\Admin\GestionPreguntasController::class, 'index'])->name('examenes.preguntas.index');
        Route::post('/examenes/{quiz_id}/preguntas', [\Modules\SISIG\Http\Controllers\Admin\GestionPreguntasController::class, 'store'])->name('examenes.preguntas.store');
        Route::put('/examenes/{quiz_id}/preguntas/{pregunta_id}', [\Modules\SISIG\Http\Controllers\Admin\GestionPreguntasController::class, 'update'])->name('examenes.preguntas.update');
        Route::delete('/examenes/{quiz_id}/preguntas/{pregunta_id}', [\Modules\SISIG\Http\Controllers\Admin\GestionPreguntasController::class, 'destroy'])->name('examenes.preguntas.destroy');

        // Módulo de Seguridad y Accesos (con limitación de tasa en cierre forzado)
        Route::get('/seguridad', [\Modules\SISIG\Http\Controllers\Admin\SeguridadController::class, 'index'])->name('seguridad.index');
        Route::delete('/seguridad/sesiones/{id}', [\Modules\SISIG\Http\Controllers\Admin\SeguridadController::class, 'cerrarSesion'])
            ->middleware('throttle:20,1')
            ->name('seguridad.sesiones.destroy');

        // Módulo de Reportes y Métricas
        Route::get('/reportes', [\Modules\SISIG\Http\Controllers\Admin\ReportesController::class, 'index'])->name('reportes.index');

        // Módulo de Auditoría de Resultados y Exámenes (Detalle pregunta por pregunta e incidentes)
        Route::get('/resultados', [\Modules\SISIG\Http\Controllers\Admin\GestionResultadosController::class, 'index'])->name('resultados.index');
        Route::get('/resultados/{id}', [\Modules\SISIG\Http\Controllers\Admin\GestionResultadosController::class, 'show'])->name('resultados.show');
        Route::post('/resultados/{id}/anular', [\Modules\SISIG\Http\Controllers\Admin\GestionResultadosController::class, 'anular'])->name('resultados.anular');

        // Módulo de Configuración de la Plataforma
        Route::get('/configuracion', [\Modules\SISIG\Http\Controllers\Admin\ConfiguracionPlataformaController::class, 'index'])->name('configuracion.index');
        Route::put('/configuracion', [\Modules\SISIG\Http\Controllers\Admin\ConfiguracionPlataformaController::class, 'update'])->name('configuracion.update');
    });

    // Módulo de Edición de Contenidos (Exclusivo editor_sisig / admin_sisig) - Protegido por RBAC
    Route::prefix('editor')->name('editor.')->middleware(['auth', CheckEditorSisig::class])->group(function () {
        Route::get('/dashboard', [DashboardControllerEditor::class, 'index'])->name('dashboard');

        // Rutas de Gestión de Contenido para el Editor
        Route::get('/contenido', [ContenidoController::class, 'index'])->name('contenido.index');
        Route::post('/contenido', [ContenidoController::class, 'store'])->name('contenido.store');
        Route::get('/contenido/{id}/editar', [ContenidoController::class, 'edit'])->name('contenido.edit');
        Route::put('/contenido/{id}', [ContenidoController::class, 'update'])->name('contenido.update');
        Route::put('/contenido/{id}/datos', [ContenidoController::class, 'updateMetadata'])->name('contenido.updateMetadata');
        Route::patch('/contenido/{id}/estado', [ContenidoController::class, 'toggleStatus'])->name('contenido.toggleStatus');
        Route::delete('/contenido/{id}', [ContenidoController::class, 'destroy'])->name('contenido.destroy');

        // Persistencia y Multimedia del Lienzo Canvas (API asíncrona)
        Route::get('/canvas/{id?}', [CanvasController::class, 'showEditor'])->name('canvas.editor');
        Route::get('/modules/{id?}/canvas', [CanvasController::class, 'getState'])->name('canvas.get');
        Route::post('/modules/{id?}/canvas', [CanvasController::class, 'saveState'])->name('canvas.save');
        Route::post('/modules/upload-media', [CanvasController::class, 'uploadMedia'])->name('canvas.upload');
        Route::get('/modules/media', [CanvasController::class, 'getMedia'])->name('canvas.media.list');
        Route::post('/modules/media/video', [CanvasController::class, 'saveVideoLink'])->name('canvas.media.video');
        Route::delete('/modules/media', [CanvasController::class, 'deleteMedia'])->name('canvas.media.delete');

        // Gestión de Exámenes (Quizzes) para el Editor
        Route::get('/examenes', [\Modules\SISIG\Http\Controllers\Editor\GestionExamenesController::class, 'index'])->name('examenes.index');
        Route::post('/examenes', [\Modules\SISIG\Http\Controllers\Editor\GestionExamenesController::class, 'store'])->name('examenes.store');
        Route::put('/examenes/{id}', [\Modules\SISIG\Http\Controllers\Editor\GestionExamenesController::class, 'update'])->name('examenes.update');
        Route::patch('/examenes/{id}/estado', [\Modules\SISIG\Http\Controllers\Editor\GestionExamenesController::class, 'toggleStatus'])->name('examenes.toggleStatus');

        // Gestión de Preguntas de Examen para el Editor
        Route::get('/examenes/{quiz_id}/preguntas', [\Modules\SISIG\Http\Controllers\Editor\GestionPreguntasController::class, 'index'])->name('examenes.preguntas.index');
        Route::post('/examenes/{quiz_id}/preguntas', [\Modules\SISIG\Http\Controllers\Editor\GestionPreguntasController::class, 'store'])->name('examenes.preguntas.store');
        Route::put('/examenes/{quiz_id}/preguntas/{pregunta_id}', [\Modules\SISIG\Http\Controllers\Editor\GestionPreguntasController::class, 'update'])->name('examenes.preguntas.update');
        Route::delete('/examenes/{quiz_id}/preguntas/{pregunta_id}', [\Modules\SISIG\Http\Controllers\Editor\GestionPreguntasController::class, 'destroy'])->name('examenes.preguntas.destroy');

        // Gestión de Participantes (Exclusivo Editor)
        Route::get('/participantes', [\Modules\SISIG\Http\Controllers\Editor\ParticipantesController::class, 'index'])->name('participantes.index');

        // Seguimiento y Reportes (Exclusivo Editor)
        Route::get('/reportes', [\Modules\SISIG\Http\Controllers\Editor\ReportesController::class, 'index'])->name('reportes.index');

        // Auditoría de Infracciones y Anti-Trampa (Exclusivo Editor)
        Route::get('/infracciones', [\Modules\SISIG\Http\Controllers\Editor\InfraccionesController::class, 'index'])->name('infracciones.index');
    });

    // Módulo del Aprendiz (Seguimiento, Inducción y Evaluaciones)
    Route::prefix('aprendiz')->name('aprendiz.')->middleware(['auth'])->group(function () {
        Route::get('/dashboard', [DashboardControllerAprendiz::class, 'index'])->name('dashboard');
        
        // Módulos de Inducción y Contenido Didáctico Interactivo
        Route::get('/induccion', [\Modules\SISIG\Http\Controllers\Aprendiz\InduccionAprendizController::class, 'index'])->name('induccion.index');
        Route::get('/induccion/{id}', [\Modules\SISIG\Http\Controllers\Aprendiz\InduccionAprendizController::class, 'show'])->name('induccion.show');

        // Mis Evaluaciones y Quices Interactivos (con rate limiting de seguridad)
        Route::get('/evaluaciones', [\Modules\SISIG\Http\Controllers\Aprendiz\EvaluacionesAprendizController::class, 'index'])->name('evaluaciones.index');
        Route::get('/evaluaciones/{id_quiz}/iniciar', [\Modules\SISIG\Http\Controllers\Aprendiz\EvaluacionesAprendizController::class, 'iniciar'])->name('evaluaciones.iniciar');
        Route::post('/evaluaciones/{id_resultado}/incidente', [\Modules\SISIG\Http\Controllers\Aprendiz\EvaluacionesAprendizController::class, 'registrarIncidente'])
            ->middleware('throttle:30,1')
            ->name('evaluaciones.incidente');
        Route::post('/evaluaciones/{id_quiz}/calificar', [\Modules\SISIG\Http\Controllers\Aprendiz\EvaluacionesAprendizController::class, 'calificar'])
            ->middleware('throttle:15,1')
            ->name('evaluaciones.calificar');
        Route::get('/evaluaciones/{id_resultado}/resultado', [\Modules\SISIG\Http\Controllers\Aprendiz\EvaluacionesAprendizController::class, 'verResultado'])->name('evaluaciones.resultado');

        // Historial y Calificaciones (Mis Resultados)
        Route::get('/historial', [\Modules\SISIG\Http\Controllers\Aprendiz\HistorialAprendizController::class, 'index'])->name('historial.index');

        // Presentación de Evaluaciones con Sistema Anti-Trampa y Auditoría (Rutas de compatibilidad)
        Route::get('/quiz/{id_quiz}/iniciar', [\Modules\SISIG\Http\Controllers\Aprendiz\EvaluacionesAprendizController::class, 'iniciar'])->name('quiz.iniciar');
        Route::get('/quiz/{id_resultado}/presentar', function ($id_resultado) {
            $resultado = \Modules\SISIG\Entities\Resultado::find($id_resultado);
            if ($resultado) {
                return redirect()->route('sisig.aprendiz.evaluaciones.iniciar', $resultado->id_quiz);
            }
            return redirect()->route('sisig.aprendiz.evaluaciones.index');
        })->name('quiz.presentar');
        Route::post('/quiz/{id_resultado}/incidente', [\Modules\SISIG\Http\Controllers\Aprendiz\EvaluacionesAprendizController::class, 'registrarIncidente'])
            ->middleware('throttle:30,1')
            ->name('quiz.incidente');
        Route::post('/quiz/{id_quiz}/finalizar', [\Modules\SISIG\Http\Controllers\Aprendiz\EvaluacionesAprendizController::class, 'calificar'])
            ->middleware('throttle:15,1')
            ->name('quiz.finalizar');
        Route::get('/quiz/{id_resultado}/resultado', [\Modules\SISIG\Http\Controllers\Aprendiz\EvaluacionesAprendizController::class, 'verResultado'])->name('quiz.resultado');
    });

    // Módulo de Perfil de Usuario (Reutilizable para cualquier rol autenticado en SISIG)
    Route::middleware(['auth'])->group(function () {
        Route::get('/perfil', [PerfilusersController::class, 'index'])->name('perfil.index');
        Route::put('/perfil', [PerfilusersController::class, 'update'])->name('perfil.update');
        Route::put('/perfil/password', [PerfilusersController::class, 'updatePassword'])->name('perfil.password');

        // Endpoints directos de Canvas Interactivo
        Route::get('/modules/{id?}/canvas', [CanvasController::class, 'getState'])->name('canvas.direct.get');
        Route::post('/modules/{id?}/canvas', [CanvasController::class, 'saveState'])->name('canvas.direct.save');
        Route::post('/modules/upload-media', [CanvasController::class, 'uploadMedia'])->name('canvas.direct.upload');
    });
});
