<?php

namespace Modules\SISIG\Http\Controllers\Editor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Modules\SISIG\Entities\Modulo;
use Modules\SISIG\Entities\ModuloContenido;
use Modules\SISIG\Helpers\HtmlSecuritySanitizer;

class ContenidoController extends Controller
{
    /**
     * Valida la autorización del usuario actual para el entorno de edición.
     */
    protected function checkEditorAuthorization(): void
    {
        if (!Auth::check()) {
            abort(403, 'Acceso denegado: Usuario no autenticado.');
        }

        $user = Auth::user();
        if (!$user->hasRole('editor_sisig') && !$user->hasRole('admin_sisig') && !$user->hasRole('sisig.admin') && !$user->hasRole('superadmin')) {
            abort(403, 'Acceso denegado: Se requieren privilegios de Editor de Contenidos o Administrador SISIG.');
        }
    }

    /**
     * Determina si el usuario tiene rol administrativo con acceso global a módulos.
     */
    protected function isAdminUser($user): bool
    {
        return $user->hasRole('admin_sisig')
            || $user->hasRole('sisig.admin')
            || $user->hasRole('superadmin');
    }

    /**
     * Resuelve el módulo verificando autorización IDOR/BOLA para editores asignados.
     */
    protected function resolveAuthorizedModulo($user, int $moduloId): Modulo
    {
        if ($this->isAdminUser($user)) {
            return Modulo::findOrFail($moduloId);
        }

        $moduloAutorizado = $user->modulosEditables()->where('sisig_modulos.id', $moduloId)->first();
        if (!$moduloAutorizado) {
            abort(403, 'Acceso denegado: No tienes autorización asignada para gestionar el contenido de este módulo.');
        }

        return $moduloAutorizado;
    }

    /**
     * Obtiene los módulos SIG autorizados para el usuario autenticado.
     */
    protected function getModulosPermitidos($user)
    {
        return $this->isAdminUser($user)
            ? Modulo::orderBy('id', 'asc')->get()
            : $user->modulosEditables()->orderBy('sisig_modulos.id', 'asc')->get();
    }

    /**
     * Muestra la lista de contenidos creados dentro de los módulos asignados al editor.
     */
    public function index()
    {
        $this->checkEditorAuthorization();

        $user = auth()->user();
        $modulos = $this->getModulosPermitidos($user);
        $modulosIds = $modulos->pluck('id')->all();

        $contenidos = $this->isAdminUser($user)
            ? ModuloContenido::with('modulo')
                ->orderByDesc('id')
                ->get()
            : (!empty($modulosIds)
                ? ModuloContenido::with('modulo')
                    ->whereIn('modulo_id', $modulosIds)
                    ->orderByDesc('id')
                    ->get()
                : collect());

        // Métricas de estado de los contenidos creados
        $totalActivos = $contenidos->count();
        $publicados   = $contenidos->where('estado', 'publicado')->count();
        $revision     = $contenidos->where('estado', 'revision')->count();
        $inactivos    = $contenidos->where('estado', 'inactivo')->count();

        return view('sisig::editor.contenido.index', compact('contenidos', 'modulos', 'totalActivos', 'publicados', 'revision', 'inactivos'));
    }

    /**
     * Carga el diseñador visual interactivo para un contenido específico.
     */
    public function edit($id)
    {
        $this->checkEditorAuthorization();

        $user = auth()->user();
        $modulos = $this->getModulosPermitidos($user);

        $contenidoSeleccionado = ModuloContenido::with('modulo')->findOrFail($id);
        $moduloSeleccionado = $this->resolveAuthorizedModulo($user, (int) $contenidoSeleccionado->modulo_id);

        return view('sisig::editor.contenido.edit', compact('modulos', 'moduloSeleccionado', 'contenidoSeleccionado'));
    }

    /**
     * Crea un nuevo contenido vinculado al módulo SIG seleccionado y abre el diseñador visual.
     */
    public function store(Request $request)
    {
        $this->checkEditorAuthorization();

        $request->validate([
            'modulo_id'   => 'required|integer|exists:sisig_modulos,id',
            'titulo'      => 'required|string|max:255',
            'estado'      => 'required|in:publicado,revision,inactivo',
            'descripcion' => 'nullable|string|max:2000',
        ]);

        $user = auth()->user();
        $modulo = $this->resolveAuthorizedModulo($user, (int) $request->modulo_id);

        $contenido = ModuloContenido::create([
            'modulo_id'   => $modulo->id,
            'titulo'      => trim($request->titulo),
            'estado'      => $request->estado,
            'descripcion' => $request->filled('descripcion') ? trim($request->descripcion) : null,
            'user_id'     => $user->id,
        ]);

        return redirect()->route('sisig.editor.contenido.edit', $contenido->id)
                         ->with('success', 'Contenido "' . ucfirst($contenido->titulo) . '" creado en el módulo "' . ucfirst($modulo->titulo) . '".');
    }

    /**
     * Actualiza el contenido formativo HTML, estado del lienzo y fondo con prevención IDOR/BOLA y XSS.
     */
    public function update(Request $request, $id)
    {
        $this->checkEditorAuthorization();

        $contenido = ModuloContenido::findOrFail($id);

        // Mitigación de IDOR / BOLA: Validar titularidad del módulo padre antes de procesar cambios
        $this->resolveAuthorizedModulo(auth()->user(), (int) $contenido->modulo_id);

        $request->validate([
            'contenido_html'         => 'nullable|string',
            'fondo_opacidad'         => 'nullable|integer|min:0|max:100',
            'fondo_imagen_recortada' => 'nullable|string',
            'quitar_fondo'           => 'nullable|in:0,1',
        ]);

        // Saneamiento de seguridad de la entrada HTML enriquecida contra Stored XSS
        $contenido->contenido_html = HtmlSecuritySanitizer::clean($request->contenido_html);

        // Gestión del fondo: remover o actualizar por nuevo recorte Base64
        if ($request->input('quitar_fondo') === '1') {
            $this->eliminarFondoAnterior($contenido);
            $contenido->fondo_imagen = null;
        } elseif ($request->filled('fondo_imagen_recortada')) {
            $nuevoFondo = $this->guardarImagenBase64($request->input('fondo_imagen_recortada'), 'fondo');
            if ($nuevoFondo) {
                $this->eliminarFondoAnterior($contenido);
                $contenido->fondo_imagen = $nuevoFondo;
            }
        }

        if ($request->has('fondo_opacidad')) {
            $contenido->fondo_opacidad = (int) $request->input('fondo_opacidad');
        }

        if ($request->filled('canvas_state')) {
            $canvasState = $request->input('canvas_state');
            if (is_string($canvasState)) {
                $decoded = json_decode($canvasState, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $canvasState = $decoded;
                }
            }
            $contenido->canvas_state = $canvasState;
        }

        $contenido->save();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Contenido y estado del lienzo actualizados exitosamente.',
                'data' => [
                    'id'             => $contenido->id,
                    'title'          => $contenido->titulo,
                    'canvas_state'   => $contenido->canvas_state,
                    'contenido_html' => $contenido->contenido_html,
                    'updated_at'     => $contenido->updated_at?->toIso8601String(),
                    'updated_human'  => $contenido->updated_at?->diffForHumans(),
                ]
            ], 200);
        }

        return redirect()->route('sisig.editor.contenido.index')
                         ->with('success', 'Contenido actualizado exitosamente.');
    }

    /**
     * Actualiza los datos básicos del contenido (título, módulo SIG, estado y descripción).
     */
    public function updateMetadata(Request $request, $id)
    {
        $this->checkEditorAuthorization();

        $contenido = ModuloContenido::findOrFail($id);
        $user = auth()->user();

        // Validar autorización tanto sobre el módulo actual como sobre el módulo destino
        $this->resolveAuthorizedModulo($user, (int) $contenido->modulo_id);

        $request->validate([
            'modulo_id'   => 'required|integer|exists:sisig_modulos,id',
            'titulo'      => 'required|string|max:255',
            'estado'      => 'required|in:publicado,revision,inactivo',
            'descripcion' => 'nullable|string|max:2000',
        ]);

        $moduloDestino = $this->resolveAuthorizedModulo($user, (int) $request->modulo_id);

        $contenido->modulo_id = $moduloDestino->id;
        $contenido->titulo = trim($request->titulo);
        $contenido->estado = $request->estado;
        $contenido->descripcion = $request->filled('descripcion') ? trim($request->descripcion) : null;

        if (!$contenido->isDirty()) {
            return redirect()->route('sisig.editor.contenido.index')
                             ->with('info', 'No se detectaron modificaciones en el contenido.');
        }

        $contenido->save();

        return redirect()->route('sisig.editor.contenido.index')
                         ->with('success', 'Contenido "' . ucfirst($contenido->titulo) . '" actualizado exitosamente.');
    }

    /**
     * Conmuta el estado de un contenido entre inactivo y activo (publicado o en revisión).
     */
    public function toggleStatus(Request $request, $id)
    {
        $this->checkEditorAuthorization();

        $contenido = ModuloContenido::findOrFail($id);
        $this->resolveAuthorizedModulo(auth()->user(), (int) $contenido->modulo_id);

        try {
            if ($contenido->estado === 'inactivo') {
                $contenido->estado = $contenido->tieneDiseno() ? 'publicado' : 'revision';
                $mensaje = 'Contenido "' . ucfirst($contenido->titulo) . '" reactivado exitosamente.';
            } else {
                $contenido->estado = 'inactivo';
                $mensaje = 'Contenido "' . ucfirst($contenido->titulo) . '" desactivado exitosamente.';
            }

            $contenido->save();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success'      => true,
                    'id_contenido' => $contenido->id,
                    'estado'       => $contenido->estado,
                    'message'      => $mensaje,
                ]);
            }

            return redirect()->route('sisig.editor.contenido.index')->with('success', $mensaje);
        } catch (\Exception $e) {
            Log::error('Error al cambiar estado de contenido en SISIG: ' . $e->getMessage(), ['exception' => $e]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Error al cambiar el estado del contenido.'], 500);
            }

            return redirect()->route('sisig.editor.contenido.index')->with('error', 'Error al cambiar el estado del contenido.');
        }
    }

    /**
     * Elimina permanentemente la tarjeta de contenido conservando el módulo SIG padre.
     */
    public function destroy(Request $request, $id)
    {
        $this->checkEditorAuthorization();

        $contenido = ModuloContenido::findOrFail($id);
        $this->resolveAuthorizedModulo(auth()->user(), (int) $contenido->modulo_id);

        try {
            $titulo = $contenido->titulo;
            $this->eliminarFondoAnterior($contenido);
            $contenido->delete();

            $mensaje = 'Contenido "' . ucfirst($titulo) . '" eliminado permanentemente.';

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success'      => true,
                    'id_contenido' => (int) $id,
                    'message'      => $mensaje,
                ]);
            }

            return redirect()->route('sisig.editor.contenido.index')->with('success', $mensaje);
        } catch (\Exception $e) {
            Log::error('Error al eliminar contenido en SISIG: ' . $e->getMessage(), ['exception' => $e]);

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Error al eliminar el contenido.'], 500);
            }

            return redirect()->route('sisig.editor.contenido.index')->with('error', 'Error al eliminar el contenido.');
        }
    }

    /**
     * Elimina de disco la imagen de fondo previa del contenido si pertenece al directorio local de SISIG.
     */
    private function eliminarFondoAnterior(ModuloContenido $contenido): void
    {
        if (
            $contenido->fondo_imagen
            && str_contains($contenido->fondo_imagen, 'modules/sisig/images/modulos/')
            && file_exists(public_path($contenido->fondo_imagen))
        ) {
            @unlink(public_path($contenido->fondo_imagen));
        }
    }

    /**
     * Decodifica y guarda una imagen Base64 DataURL validando formato, tamaño y encabezados binarios.
     */
    private function guardarImagenBase64($dataUrl, $prefijo = 'modulo'): ?string
    {
        if (!is_string($dataUrl)) {
            return null;
        }

        if (preg_match('/^data:image\/(jpeg|png|webp);base64,([A-Za-z0-9+\/=\r\n]+)$/', $dataUrl, $matches)) {
            $type = strtolower($matches[1]);
            if ($type === 'jpeg') {
                $type = 'jpg';
            }

            $decoded = base64_decode($matches[2], true);
            if ($decoded === false || strlen($decoded) === 0) {
                return null;
            }

            // Límite de tamaño estricto de 2.5 MB para prevenir agotamiento de memoria
            if (strlen($decoded) > 2621440) {
                return null;
            }

            // Comprobar que realmente contiene una cabecera de imagen binaria válida
            $imageInfo = @getimagesizefromstring($decoded);
            if ($imageInfo === false) {
                return null;
            }

            $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];
            if (!in_array($imageInfo['mime'], $allowedMimeTypes, true)) {
                return null;
            }

            $filename = $prefijo . '_' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $type;
            $destinationDir = public_path('modules/sisig/images/modulos');
            
            if (!file_exists($destinationDir)) {
                mkdir($destinationDir, 0755, true);
            }
            
            file_put_contents($destinationDir . DIRECTORY_SEPARATOR . $filename, $decoded);
            return 'modules/sisig/images/modulos/' . $filename;
        }
        
        return null;
    }
}
