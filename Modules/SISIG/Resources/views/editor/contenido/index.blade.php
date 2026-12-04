<x-sisig::layouts.editor title="Gestión de Contenidos">
    <div class="space-y-6 sm:space-y-8 animate-fade-in pb-12">

        <!-- 1. Encabezado de la Sección -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-200">
            <div>
                <h1 class="text-2xl sm:text-3xl font-black text-[#343A40] tracking-tight flex items-center gap-2.5">
                    <i class="fas fa-layer-group text-[#33FF57]"></i>
                    <span>Gestión de Contenidos SIG</span>
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">Control SISIG &bull; SENA Empresa &bull; {{ $totalActivos ?? $contenidos->count() }} contenidos creados</p>
            </div>

            <div class="self-start lg:self-auto flex items-center gap-3">
                <button type="button" onclick="abrirModalCrearContenidoEditor()"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs font-black text-[#1A2B4C] bg-[#33FF57] hover:bg-[#2ae049] shadow-md shadow-emerald-500/20 transition-all transform hover:-translate-y-0.5 cursor-pointer">
                    <i class="fas fa-plus text-xs"></i>
                    <span>Contenido</span>
                </button>
            </div>
        </div>

        <!-- 2. Tarjetas de Métricas Clave (KPIs) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            
            <!-- Total Creados -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs hover:shadow-md transition-all duration-200 group flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Total Creados</span>
                    <div class="w-8 h-8 rounded-full bg-blue-50 text-[#1A2B4C] flex items-center justify-center text-xs flex-shrink-0 group-hover:scale-105 transition-transform">
                        <i class="fas fa-file-alt"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <h3 class="text-2xl sm:text-3xl font-extrabold text-[#343A40] tracking-tight">{{ $totalActivos ?? $contenidos->count() }}</h3>
                    <div class="mt-1 text-xs text-slate-400 font-medium">
                        <span>Contenidos en el sistema</span>
                    </div>
                </div>
            </div>

            <!-- Publicados -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs hover:shadow-md transition-all duration-200 group flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Publicados</span>
                    <div class="w-8 h-8 rounded-full bg-emerald-50 text-[#2E6F40] flex items-center justify-center text-xs flex-shrink-0 group-hover:scale-105 transition-transform">
                        <i class="fas fa-check"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <h3 class="text-2xl sm:text-3xl font-extrabold text-[#343A40] tracking-tight">{{ $publicados ?? $contenidos->where('estado', 'publicado')->count() }}</h3>
                    <div class="mt-1 text-xs text-slate-400 font-medium">
                        <span>Visibles para aprendices</span>
                    </div>
                </div>
            </div>

            <!-- En revisión -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs hover:shadow-md transition-all duration-200 group flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">En Revisión</span>
                    <div class="w-8 h-8 rounded-full bg-amber-50 text-amber-600 flex items-center justify-center text-xs flex-shrink-0 group-hover:scale-105 transition-transform">
                        <i class="fas fa-pencil-alt"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <h3 class="text-2xl sm:text-3xl font-extrabold text-[#343A40] tracking-tight">{{ $revision ?? $contenidos->where('estado', 'revision')->count() }}</h3>
                    <div class="mt-1 text-xs text-slate-400 font-medium">
                        <span>Borradores pendientes</span>
                    </div>
                </div>
            </div>

            <!-- Inactivos -->
            <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs hover:shadow-md transition-all duration-200 group flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-500">Inactivos</span>
                    <div class="w-8 h-8 rounded-full bg-rose-50 text-rose-500 flex items-center justify-center text-xs flex-shrink-0 group-hover:scale-105 transition-transform">
                        <i class="fas fa-archive"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <h3 class="text-2xl sm:text-3xl font-extrabold text-[#343A40] tracking-tight">{{ $inactivos ?? $contenidos->where('estado', 'inactivo')->count() }}</h3>
                    <div class="mt-1 text-xs text-slate-400 font-medium">
                        <span>Ocultos o dados de baja</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Barra de Búsqueda y Filtros Rápidos -->
        <div class="bg-white rounded-3xl p-4 sm:p-5 border border-slate-200/90 shadow-sm flex flex-col md:flex-row gap-4 items-center justify-between">
            <div class="relative w-full md:w-96">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" id="filtro-buscar" placeholder="Buscar contenido por título, módulo o norma..." 
                       class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:ring-2 focus:ring-sena-green/50 transition-all outline-none text-slate-700 placeholder-slate-400 shadow-inner">
            </div>
            
            <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                <select id="filtro-seccion" class="bg-slate-50 border border-slate-200 text-slate-700 font-medium text-sm rounded-2xl px-4 py-3 focus:ring-2 focus:ring-sena-green/50 outline-none w-full sm:w-auto cursor-pointer transition-all hover:bg-slate-100">
                    <option value="">Todos los módulos</option>
                    @foreach($modulos as $m)
                        <option value="{{ strtolower($m->titulo) }}">{{ $m->titulo }}</option>
                    @endforeach
                </select>
                
                <select id="filtro-estado" class="bg-slate-50 border border-slate-200 text-slate-700 font-medium text-sm rounded-2xl px-4 py-3 focus:ring-2 focus:ring-sena-green/50 outline-none w-full sm:w-auto cursor-pointer transition-all hover:bg-slate-100">
                    <option value="">Todos los estados</option>
                    <option value="publicado">Publicado</option>
                    <option value="revision">En revisión</option>
                    <option value="inactivo">Inactivo</option>
                </select>
            </div>
        </div>

        <!-- 4. Listado de Contenidos Creados o Estado Vacío -->
        <div class="space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2 border-b border-slate-200">
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-800 flex items-center gap-2.5">
                        <i class="fas fa-layer-group text-sena-green"></i>
                        <span>Catálogo de Contenidos SIG</span>
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">Contenidos formativos creados y organizados por módulo temático del SIG</p>
                </div>
            </div>

            @if($contenidos->isEmpty())
                <div class="py-16 px-6 text-center rounded-3xl bg-white border border-dashed border-slate-300 shadow-sm flex flex-col items-center justify-center">
                    <div class="w-20 h-20 rounded-3xl bg-slate-50 border border-slate-200 text-slate-400 flex items-center justify-center text-3xl mb-5 shadow-inner">
                        <i class="fas fa-folder-open"></i>
                    </div>
                    @if($modulos->isEmpty())
                        @if(auth()->user()->hasRole('admin_sisig') || auth()->user()->hasRole('sisig.admin') || auth()->user()->hasRole('superadmin'))
                            <h4 class="text-xl font-bold text-slate-800">Aún no hay módulos SIG creados</h4>
                            <p class="text-sm text-slate-500 max-w-md mx-auto mt-2 leading-relaxed">
                                Para crear contenido formativo, registra primero al menos un módulo temático desde Gestión de Módulos.
                            </p>
                        @else
                            <h4 class="text-xl font-bold text-slate-800">Aún no tienes módulos SIG asignados</h4>
                            <p class="text-sm text-slate-500 max-w-md mx-auto mt-2 leading-relaxed">
                                Para crear contenido formativo, un Administrador SISIG debe asignarte primero los módulos temáticos correspondientes desde Configuración.
                            </p>
                        @endif
                    @else
                        <h4 class="text-xl font-bold text-slate-800">Aún no hay contenidos creados</h4>
                        <p class="text-sm text-slate-500 max-w-md mx-auto mt-2 leading-relaxed mb-6">
                            Crea tu primer contenido formativo seleccionando el módulo SIG al que pertenece; heredará automáticamente el logo y la norma de ese módulo.
                        </p>
                        <button type="button" onclick="abrirModalCrearContenidoEditor()" 
                                class="inline-flex items-center gap-2 px-6 py-2.5 bg-[#33FF57] hover:bg-[#2ae049] text-[#1A2B4C] font-black rounded-full shadow-sena transition-all cursor-pointer">
                            <i class="fas fa-plus text-xs"></i>
                            <span>Contenido</span>
                        </button>
                    @endif
                </div>
            @else
                <div id="grid-modulos-editor" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    @foreach($contenidos as $contenido)
                        @php
                            $moduloPadre = $contenido->modulo;
                            $tieneDiseno = $contenido->tieneDiseno();
                        @endphp
                        <div class="modulo-card bg-white rounded-2xl border border-slate-200/90 shadow-sm hover:shadow-md transition-all duration-300 relative group flex flex-col h-full overflow-hidden"
                             data-titulo="{{ strtolower($contenido->titulo) }}"
                             data-modulo="{{ strtolower($moduloPadre?->titulo ?? '') }}"
                             data-norma="{{ strtolower($moduloPadre?->norma ?? '') }}"
                             data-estado="{{ strtolower($contenido->estado) }}">

                            <!-- 1. Cabecera con logo heredado automáticamente del módulo SIG seleccionado -->
                            <div class="bg-gradient-to-r from-[#1A2B4C] to-[#243B66] p-5 text-white relative">
                                <div class="flex items-center justify-between mb-3 gap-2">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        @if($moduloPadre && $moduloPadre->imagen)
                                            <img src="{{ asset($moduloPadre->imagen) }}" alt="{{ $moduloPadre->titulo }}" class="w-9 h-9 object-cover rounded-full border border-white/30 shadow-xs flex-shrink-0">
                                        @else
                                            <div class="w-9 h-9 rounded-full bg-white/10 border border-white/20 flex items-center justify-center text-white text-xs flex-shrink-0">
                                                <i class="{{ $moduloPadre?->icon_class ?? 'fas fa-layer-group' }}"></i>
                                            </div>
                                        @endif
                                        <span class="px-2.5 py-0.5 rounded-full bg-white/15 border border-white/20 text-[10px] font-bold text-slate-100 truncate">
                                            {{ $moduloPadre?->titulo ?? 'Módulo SIG' }}
                                        </span>
                                    </div>

                                    <!-- Estado del contenido -->
                                    <div class="flex-shrink-0">
                                        @if($contenido->estado == 'publicado')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white text-[#2E6F40] text-xs font-black shadow-xs">
                                                <span class="w-2 h-2 rounded-full bg-[#33FF57]"></span>
                                                <span>Publicado</span>
                                            </span>
                                        @elseif($contenido->estado == 'revision')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white text-amber-700 text-xs font-black shadow-xs">
                                                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                                <span>En Revisión</span>
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white text-rose-700 text-xs font-black shadow-xs">
                                                <span class="w-2 h-2 rounded-full bg-rose-500"></span>
                                                <span>Inactivo</span>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Título del contenido y norma del módulo padre -->
                                <h3 class="font-extrabold text-white text-lg tracking-tight leading-snug" style="color: #ffffff !important;">{{ $contenido->titulo }}</h3>
                                <p class="text-xs text-slate-200 font-medium mt-0.5" style="color: #e2e8f0 !important;">
                                    <i class="fas fa-tags text-slate-300 mr-1"></i> {{ $moduloPadre?->norma ?: 'SIG Institucional' }}
                                </p>
                            </div>

                            <!-- 2. Cuerpo de la Tarjeta -->
                            <div class="p-5 flex flex-col flex-grow justify-between space-y-4 bg-white">
                                <div class="space-y-2">
                                    <div class="flex items-center justify-between">
                                        @if($tieneDiseno)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-[#2E6F40] text-[11px] font-bold">
                                                <i class="fas fa-check-circle text-[10px]"></i>
                                                <span>Contenido diseñado</span>
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-[11px] font-bold">
                                                <i class="fas fa-clock text-[10px]"></i>
                                                <span>Pendiente de diseño</span>
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-slate-600 text-xs leading-relaxed line-clamp-2">
                                        {{ $contenido->descripcion ?: 'Sin descripción registrada para este contenido.' }}
                                    </p>
                                </div>

                                <!-- Módulo SIG asociado -->
                                <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-between text-xs">
                                    <span class="text-slate-500 font-bold text-[11px]">Módulo SIG</span>
                                    <span class="font-black text-[#1A2B4C] truncate max-w-[160px]">{{ $moduloPadre?->titulo ?? '—' }}</span>
                                </div>

                                <!-- Acciones -->
                                <div class="flex items-center justify-between pt-3 border-t border-slate-100 mt-auto">
                                    <div class="flex items-center gap-1.5 text-xs text-slate-400 font-bold">
                                        <i class="far fa-calendar-alt text-slate-400"></i>
                                        <span>{{ $contenido->created_at ? $contenido->created_at->format('d M Y') : '—' }}</span>
                                    </div>
                                    
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('sisig.editor.contenido.edit', $contenido->id) }}" 
                                           class="px-3.5 py-1.5 rounded-full text-xs font-black text-[#1A2B4C] bg-[#33FF57] hover:bg-[#2ae049] shadow-md shadow-emerald-500/20 transition-all flex items-center justify-center gap-1.5 cursor-pointer">
                                            <i class="fas fa-pencil-alt text-xs text-[#1A2B4C]"></i>
                                            <span>Contenido</span>
                                        </a>

                                        <!-- Editar datos del contenido (Título, Módulo, Estado, Descripción) -->
                                        <button type="button"
                                                onclick="abrirModalEditarContenidoEditor(this)"
                                                data-update-url="{{ route('sisig.editor.contenido.updateMetadata', $contenido->id) }}"
                                                data-modulo-id="{{ $contenido->modulo_id }}"
                                                data-titulo="{{ $contenido->titulo }}"
                                                data-estado="{{ $contenido->estado }}"
                                                data-descripcion="{{ $contenido->descripcion ?? '' }}"
                                                title="Editar título, módulo, estado o descripción"
                                                class="w-8 h-8 rounded-full bg-white hover:bg-slate-100 border border-slate-300 text-slate-600 hover:text-slate-900 flex items-center justify-center shadow-2xs transition-all cursor-pointer">
                                            <i class="fas fa-edit text-xs"></i>
                                        </button>

                                        <!-- Desactivar / Reactivar contenido (Exclusivo Editor) -->
                                        <form id="form-toggle-contenido-{{ $contenido->id }}" action="{{ route('sisig.editor.contenido.toggleStatus', $contenido->id) }}" method="POST" class="m-0 p-0 inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="button"
                                                    onclick="confirmarToggleContenido('form-toggle-contenido-{{ $contenido->id }}', '{{ addslashes($contenido->titulo) }}', '{{ $contenido->estado }}', {{ $tieneDiseno ? 'true' : 'false' }})"
                                                    title="{{ $contenido->estado === 'inactivo' ? 'Reactivar contenido' : 'Desactivar contenido' }}"
                                                    class="w-8 h-8 rounded-full bg-white {{ $contenido->estado === 'inactivo' ? 'hover:bg-emerald-50 border border-emerald-300 hover:border-emerald-400 text-emerald-600 hover:text-emerald-800' : 'hover:bg-amber-50 border border-amber-300 hover:border-amber-400 text-amber-600 hover:text-amber-800' }} flex items-center justify-center shadow-2xs transition-all cursor-pointer">
                                                <i class="fas {{ $contenido->estado === 'inactivo' ? 'fa-check' : 'fa-ban' }} text-xs"></i>
                                            </button>
                                        </form>

                                        <!-- Eliminar contenido (Doble advertencia de confirmación) -->
                                        <form id="form-eliminar-contenido-{{ $contenido->id }}" action="{{ route('sisig.editor.contenido.destroy', $contenido->id) }}" method="POST" class="m-0 p-0 inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    onclick="confirmarEliminarContenido('form-eliminar-contenido-{{ $contenido->id }}', '{{ addslashes($contenido->titulo) }}', '{{ addslashes($moduloPadre?->titulo ?? 'Módulo SIG') }}')"
                                                    title="Eliminar contenido"
                                                    class="w-8 h-8 rounded-full bg-white hover:bg-rose-50 border border-rose-300 hover:border-rose-400 text-rose-500 hover:text-rose-700 flex items-center justify-center shadow-2xs transition-all cursor-pointer">
                                                <i class="fas fa-trash-alt text-xs"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Mensaje de no resultados para filtros -->
                <div id="no-results-msg" class="hidden py-12 px-6 text-center rounded-3xl bg-white border border-slate-200 shadow-sm">
                    <i class="fas fa-search text-3xl text-slate-300 mb-3 block"></i>
                    <p class="text-sm font-bold text-slate-700">No se encontraron contenidos coincidentes con la búsqueda o filtro aplicado.</p>
                </div>
            @endif
        </div>

    </div>

    <!-- Modal Crear Nuevo Contenido -->
    <div id="modalCrearContenidoEditor" class="fixed inset-0 z-[100] hidden flex items-center justify-center p-4">
        <!-- Backdrop oscuro -->
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity cursor-pointer" onclick="cerrarModalCrearContenidoEditor()"></div>
        
        <!-- Modal Contenedor -->
        <div class="relative w-full max-w-lg bg-white rounded-3xl p-6 sm:p-7 shadow-2xl border border-slate-200 animate-scale-in max-h-[90vh] overflow-y-auto">
            
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <i class="fas fa-file-alt text-2xl text-[#33FF57] sisig-neon-icon"></i>
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Crear Nuevo Contenido</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Elige el módulo SIG y su logo se asignará automáticamente</p>
                    </div>
                </div>
                <button type="button" onclick="cerrarModalCrearContenidoEditor()" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer flex-shrink-0" title="Cerrar modal">
                    <i class="fas fa-times text-sm leading-none"></i>
                </button>
            </div>

            @if($modulos->isEmpty())
                <div class="mt-5 p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-xs leading-relaxed">
                    <p class="font-bold mb-1"><i class="fas fa-exclamation-triangle mr-1"></i> No tienes módulos SIG asignados</p>
                    <p>Para crear contenido, solicita a un Administrador SISIG que te asigne al menos un módulo temático.</p>
                </div>
                <div class="flex items-center justify-end pt-5">
                    <button type="button" onclick="cerrarModalCrearContenidoEditor()" 
                            class="px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-slate-600 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 transition-all cursor-pointer">
                        Cerrar
                    </button>
                </div>
            @else
                <!-- Formulario -->
                <form action="{{ route('sisig.editor.contenido.store') }}" method="POST" class="mt-5 space-y-4" id="formCrearContenidoEditor">
                    @csrf

                    <div>
                        <label for="editor-contenido-modulo-id" class="text-xs font-bold text-slate-700 block mb-1">Módulo SIG al que pertenece *</label>
                        <select name="modulo_id" id="editor-contenido-modulo-id" required
                                class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm focus:bg-white focus:border-sena-green focus:ring-2 focus:ring-sena-green/20 outline-none transition-all cursor-pointer">
                            <option value="" disabled selected>-- Selecciona un módulo SIG --</option>
                            @foreach($modulos as $modulo)
                                <option value="{{ $modulo->id }}"
                                        data-titulo="{{ $modulo->titulo }}"
                                        data-norma="{{ $modulo->norma ?: 'SIG Institucional' }}"
                                        data-imagen="{{ $modulo->imagen ? asset($modulo->imagen) : '' }}"
                                        data-icon="{{ $modulo->icon_class ?? 'fas fa-layer-group' }}">
                                    {{ $modulo->titulo }}{{ $modulo->norma ? ' (' . $modulo->norma . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Vista previa automática del logo del módulo seleccionado -->
                    <div id="preview-modulo-logo-box" class="hidden p-3.5 rounded-2xl bg-slate-50 border border-slate-200 flex items-center gap-3">
                        <div id="preview-modulo-logo-wrapper" class="w-11 h-11 rounded-full bg-[#1A2B4C] text-white flex items-center justify-center overflow-hidden flex-shrink-0 border border-slate-300 shadow-xs">
                            <i class="fas fa-layer-group text-sm"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-slate-800 truncate" id="preview-modulo-titulo">Módulo SIG</p>
                            <p class="text-[11px] text-slate-500 truncate" id="preview-modulo-norma">Logo asignado automáticamente del módulo</p>
                        </div>
                    </div>

                    <div>
                        <label for="editor-contenido-titulo" class="text-xs font-bold text-slate-700 block mb-1">Título del Contenido *</label>
                        <input type="text" name="titulo" id="editor-contenido-titulo" required placeholder="Ej. Manejo Integral de Residuos Sólidos" 
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm focus:bg-white focus:border-sena-green focus:ring-2 focus:ring-sena-green/20 outline-none transition-all">
                    </div>

                    <div>
                        <label for="editor-contenido-estado" class="text-xs font-bold text-slate-700 block mb-1">Estado inicial *</label>
                        <select name="estado" id="editor-contenido-estado" required
                                class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm focus:bg-white focus:border-sena-green focus:ring-2 focus:ring-sena-green/20 outline-none transition-all cursor-pointer">
                            <option value="revision">En Revisión (Borrador de trabajo)</option>
                            <option value="publicado">Publicado (Visible para aprendices)</option>
                            <option value="inactivo">Inactivo (Oculto)</option>
                        </select>
                    </div>

                    <div>
                        <label for="editor-contenido-descripcion" class="text-xs font-bold text-slate-700 block mb-1">Descripción breve del contenido</label>
                        <textarea name="descripcion" id="editor-contenido-descripcion" rows="3" placeholder="Resume brevemente la temática o alcance de este contenido..." 
                                  class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm focus:bg-white focus:border-sena-green focus:ring-2 focus:ring-sena-green/20 outline-none transition-all resize-y"></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <button type="button" onclick="cerrarModalCrearContenidoEditor()" 
                                class="px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-slate-600 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 transition-all cursor-pointer">
                            Cancelar
                        </button>
                        <button type="submit" 
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-black text-[#1A2B4C] bg-[#33FF57] hover:bg-[#2ae049] shadow-md shadow-emerald-500/20 transition-all transform hover:-translate-y-0.5 cursor-pointer">
                            <i class="fas fa-save text-xs text-[#1A2B4C]"></i>
                            <span>Guardar</span>
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>

    <!-- Modal Editar Datos del Contenido -->
    <div id="modalEditarContenidoEditor" class="fixed inset-0 z-[100] hidden flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity cursor-pointer" onclick="cerrarModalEditarContenidoEditor()"></div>

        <div class="relative w-full max-w-lg bg-white rounded-3xl p-6 sm:p-7 shadow-2xl border border-slate-200 animate-scale-in max-h-[90vh] overflow-y-auto">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <i class="fas fa-edit text-2xl text-[#33FF57] sisig-neon-icon"></i>
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Editar Contenido</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Modifica el título, módulo SIG, estado y descripción</p>
                    </div>
                </div>
                <button type="button" onclick="cerrarModalEditarContenidoEditor()" class="w-8 h-8 rounded-lg flex items-center justify-center text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer flex-shrink-0" title="Cerrar modal">
                    <i class="fas fa-times text-sm leading-none"></i>
                </button>
            </div>

            <form id="formEditarContenidoEditor" action="" method="POST" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="edit-contenido-modulo-id" class="text-xs font-bold text-slate-700 block mb-1">Módulo SIG al que pertenece *</label>
                    <select name="modulo_id" id="edit-contenido-modulo-id" required
                            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm focus:bg-white focus:border-sena-green focus:ring-2 focus:ring-sena-green/20 outline-none transition-all cursor-pointer">
                        @foreach($modulos as $modulo)
                            <option value="{{ $modulo->id }}"
                                    data-titulo="{{ $modulo->titulo }}"
                                    data-norma="{{ $modulo->norma ?: 'SIG Institucional' }}"
                                    data-imagen="{{ $modulo->imagen ? asset($modulo->imagen) : '' }}"
                                    data-icon="{{ $modulo->icon_class ?? 'fas fa-layer-group' }}">
                                {{ $modulo->titulo }}{{ $modulo->norma ? ' (' . $modulo->norma . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Vista previa automática del logo del módulo seleccionado -->
                <div id="edit-preview-modulo-logo-box" class="hidden p-3.5 rounded-2xl bg-slate-50 border border-slate-200 flex items-center gap-3">
                    <div id="edit-preview-modulo-logo-wrapper" class="w-11 h-11 rounded-full bg-[#1A2B4C] text-white flex items-center justify-center overflow-hidden flex-shrink-0 border border-slate-300 shadow-xs">
                        <i class="fas fa-layer-group text-sm"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-slate-800 truncate" id="edit-preview-modulo-titulo">Módulo SIG</p>
                        <p class="text-[11px] text-slate-500 truncate" id="edit-preview-modulo-norma">Logo automático del módulo</p>
                    </div>
                </div>

                <div>
                    <label for="edit-contenido-titulo" class="text-xs font-bold text-slate-700 block mb-1">Título del Contenido *</label>
                    <input type="text" name="titulo" id="edit-contenido-titulo" required
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm focus:bg-white focus:border-sena-green focus:ring-2 focus:ring-sena-green/20 outline-none transition-all">
                </div>

                <div>
                    <label for="edit-contenido-estado" class="text-xs font-bold text-slate-700 block mb-1">Estado de publicación *</label>
                    <select name="estado" id="edit-contenido-estado" required
                            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm focus:bg-white focus:border-sena-green focus:ring-2 focus:ring-sena-green/20 outline-none transition-all cursor-pointer">
                        <option value="revision">En Revisión (Borrador de trabajo)</option>
                        <option value="publicado">Publicado (Visible para aprendices)</option>
                        <option value="inactivo">Inactivo (Oculto)</option>
                    </select>
                </div>

                <div>
                    <label for="edit-contenido-descripcion" class="text-xs font-bold text-slate-700 block mb-1">Descripción breve del contenido</label>
                    <textarea name="descripcion" id="edit-contenido-descripcion" rows="3"
                              placeholder="Resume brevemente la temática o alcance de este contenido..."
                              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm focus:bg-white focus:border-sena-green focus:ring-2 focus:ring-sena-green/20 outline-none transition-all resize-y"></textarea>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                    <button type="button" onclick="cerrarModalEditarContenidoEditor()"
                            class="px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold text-slate-600 hover:text-slate-800 bg-slate-100 hover:bg-slate-200 transition-all cursor-pointer">
                        Cancelar
                    </button>
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-xs sm:text-sm font-black text-[#1A2B4C] bg-[#33FF57] hover:bg-[#2ae049] shadow-md shadow-emerald-500/20 transition-all transform hover:-translate-y-0.5 cursor-pointer">
                        <i class="fas fa-save text-xs text-[#1A2B4C]"></i>
                        <span>Guardar</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let contenidoOriginalSnapshot = '';

        function abrirModalCrearContenidoEditor() {
            document.getElementById('modalCrearContenidoEditor').classList.remove('hidden');
            if (window.lockBodyScroll) window.lockBodyScroll(true);
        }

        function cerrarModalCrearContenidoEditor() {
            document.getElementById('modalCrearContenidoEditor').classList.add('hidden');
            if (window.lockBodyScroll) window.lockBodyScroll(false);
        }

        function actualizarPreviewLogoModulo(selectEl, boxEl, wrapperEl, titleEl, normaEl) {
            if (!selectEl || !boxEl) return;
            const option = selectEl.options[selectEl.selectedIndex];
            if (!option || !option.value) {
                boxEl.classList.add('hidden');
                return;
            }

            const imgSrc = option.dataset.imagen || '';
            const iconClass = option.dataset.icon || 'fas fa-layer-group';
            const titulo = option.dataset.titulo || '';
            const norma = option.dataset.norma || 'SIG Institucional';

            wrapperEl.innerHTML = '';
            if (imgSrc) {
                const img = document.createElement('img');
                img.src = imgSrc;
                img.alt = titulo;
                img.className = 'w-full h-full object-cover';
                wrapperEl.appendChild(img);
            } else {
                const icon = document.createElement('i');
                icon.className = iconClass + ' text-sm';
                wrapperEl.appendChild(icon);
            }

            titleEl.textContent = titulo;
            normaEl.textContent = 'Logo automático del módulo • ' + norma;
            boxEl.classList.remove('hidden');
        }

        const selectModuloContenido = document.getElementById('editor-contenido-modulo-id');
        const previewLogoBox = document.getElementById('preview-modulo-logo-box');
        const previewLogoWrapper = document.getElementById('preview-modulo-logo-wrapper');
        const previewModuloTitulo = document.getElementById('preview-modulo-titulo');
        const previewModuloNorma = document.getElementById('preview-modulo-norma');

        if (selectModuloContenido) {
            selectModuloContenido.addEventListener('change', function() {
                actualizarPreviewLogoModulo(this, previewLogoBox, previewLogoWrapper, previewModuloTitulo, previewModuloNorma);
            });
        }

        const editFormContenido = document.getElementById('formEditarContenidoEditor');
        const editSelectModulo = document.getElementById('edit-contenido-modulo-id');
        const editPreviewLogoBox = document.getElementById('edit-preview-modulo-logo-box');
        const editPreviewLogoWrapper = document.getElementById('edit-preview-modulo-logo-wrapper');
        const editPreviewModuloTitulo = document.getElementById('edit-preview-modulo-titulo');
        const editPreviewModuloNorma = document.getElementById('edit-preview-modulo-norma');
        const editInputTitulo = document.getElementById('edit-contenido-titulo');
        const editSelectEstado = document.getElementById('edit-contenido-estado');
        const editTextareaDesc = document.getElementById('edit-contenido-descripcion');

        function getContenidoFormSnapshot() {
            return JSON.stringify({
                modulo_id: editSelectModulo ? editSelectModulo.value : '',
                titulo: editInputTitulo ? editInputTitulo.value.trim() : '',
                estado: editSelectEstado ? editSelectEstado.value : '',
                descripcion: editTextareaDesc ? editTextareaDesc.value.trim() : '',
            });
        }

        function abrirModalEditarContenidoEditor(btn) {
            if (!btn || !editFormContenido) return;

            editFormContenido.action = btn.dataset.updateUrl || '';
            if (editSelectModulo) editSelectModulo.value = btn.dataset.moduloId || '';
            if (editInputTitulo) editInputTitulo.value = btn.dataset.titulo || '';
            if (editSelectEstado) editSelectEstado.value = btn.dataset.estado || 'revision';
            if (editTextareaDesc) editTextareaDesc.value = btn.dataset.descripcion || '';

            actualizarPreviewLogoModulo(editSelectModulo, editPreviewLogoBox, editPreviewLogoWrapper, editPreviewModuloTitulo, editPreviewModuloNorma);
            contenidoOriginalSnapshot = getContenidoFormSnapshot();

            document.getElementById('modalEditarContenidoEditor').classList.remove('hidden');
            if (window.lockBodyScroll) window.lockBodyScroll(true);
        }

        function cerrarModalEditarContenidoEditor() {
            document.getElementById('modalEditarContenidoEditor').classList.add('hidden');
            if (window.lockBodyScroll) window.lockBodyScroll(false);
        }

        if (editSelectModulo) {
            editSelectModulo.addEventListener('change', function() {
                actualizarPreviewLogoModulo(this, editPreviewLogoBox, editPreviewLogoWrapper, editPreviewModuloTitulo, editPreviewModuloNorma);
            });
        }

        if (editFormContenido) {
            editFormContenido.addEventListener('submit', function(e) {
                if (contenidoOriginalSnapshot && getContenidoFormSnapshot() === contenidoOriginalSnapshot) {
                    e.preventDefault();
                    cerrarModalEditarContenidoEditor();
                    if (window.mostrarAlertaBanner) {
                        window.mostrarAlertaBanner('No se detectaron modificaciones en el contenido.', 'info');
                    }
                }
            });
        }

        // ==========================================
        // FILTRADO REACTIVO EN VIVO DE CONTENIDOS
        // ==========================================
        const inputBuscar = document.getElementById('filtro-buscar');
        const selectSeccion = document.getElementById('filtro-seccion');
        const selectEstado = document.getElementById('filtro-estado');
        const cards = document.querySelectorAll('.modulo-card');
        const noResultsMsg = document.getElementById('no-results-msg');

        function filtrarModulos() {
            const query = inputBuscar ? inputBuscar.value.toLowerCase().trim() : '';
            const moduloFiltro = selectSeccion ? selectSeccion.value.toLowerCase().trim() : '';
            const estado = selectEstado ? selectEstado.value.toLowerCase().trim() : '';

            let visibles = 0;
            cards.forEach(card => {
                const titulo = card.dataset.titulo || '';
                const modulo = card.dataset.modulo || '';
                const norma = card.dataset.norma || '';
                const cardEstado = card.dataset.estado || '';

                const matchesQuery = !query || titulo.includes(query) || modulo.includes(query) || norma.includes(query);
                const matchesSeccion = !moduloFiltro || modulo === moduloFiltro;
                const matchesEstado = !estado || cardEstado === estado;

                if (matchesQuery && matchesSeccion && matchesEstado) {
                    card.style.display = '';
                    visibles++;
                } else {
                    card.style.display = 'none';
                }
            });

            if (noResultsMsg) {
                noResultsMsg.classList.toggle('hidden', visibles > 0);
            }
        }

        if (inputBuscar) inputBuscar.addEventListener('input', filtrarModulos);
        if (selectSeccion) selectSeccion.addEventListener('change', filtrarModulos);
        if (selectEstado) selectEstado.addEventListener('change', filtrarModulos);

        // Cerrar modales al presionar Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const modalCrear = document.getElementById('modalCrearContenidoEditor');
                if (modalCrear && !modalCrear.classList.contains('hidden')) {
                    cerrarModalCrearContenidoEditor();
                }
                const modalEditar = document.getElementById('modalEditarContenidoEditor');
                if (modalEditar && !modalEditar.classList.contains('hidden')) {
                    cerrarModalEditarContenidoEditor();
                }
            }
        });

        // ==========================================
        // DESACTIVAR / REACTIVAR Y ELIMINAR CONTENIDO
        // ==========================================
        async function ejecutarAccionContenidoAjax(form, method, errorDefault) {
            const token = form.querySelector('input[name="_token"]')?.value || '{{ csrf_token() }}';
            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': token
                    },
                    body: JSON.stringify({ _method: method })
                });
                const data = await response.json();
                if (data.success) {
                    if (window.mostrarAlertaBanner) {
                        window.mostrarAlertaBanner(data.message, 'success');
                    }
                    setTimeout(() => {
                        window.location.reload();
                    }, 500);
                } else if (window.mostrarAlertaBanner) {
                    window.mostrarAlertaBanner(data.message || errorDefault, 'danger');
                }
            } catch (err) {
                console.error(err);
                if (window.mostrarAlertaBanner) {
                    window.mostrarAlertaBanner('Error de conexión al procesar la solicitud.', 'danger');
                }
            } finally {
                if (window.cerrarModalConfirmacion) window.cerrarModalConfirmacion();
            }
        }

        function confirmarToggleContenido(formId, tituloContenido, estadoActual = 'publicado', tieneDiseno = true) {
            const form = typeof formId === 'string' ? document.getElementById(formId) : formId;
            if (!form) return;

            const esInactivo = (estadoActual === 'inactivo');

            window.abrirModalConfirmacion({
                tipo: esInactivo ? 'info' : 'warning',
                titulo: esInactivo ? '¿Reactivar contenido?' : '¿Desactivar contenido?',
                descripcion: esInactivo
                    ? (tieneDiseno
                        ? 'El contenido volverá a estar publicado y visible para los aprendices.'
                        : 'El contenido volverá a estado En Revisión para que puedas diseñarlo y publicarlo.')
                    : 'El contenido pasará a estado inactivo y dejará de mostrarse a los aprendices en las inducciones.',
                item: tituloContenido,
                itemTag: 'Contenido seleccionado',
                advertencia: esInactivo
                    ? 'Puedes volver a ocultarlo en cualquier momento con el botón de desactivación.'
                    : 'No se borrará el diseño guardado; podrás reactivarlo cuando lo necesites.',
                btnTexto: esInactivo ? 'Sí, reactivar' : 'Sí, desactivar',
                btnIcon: esInactivo ? 'fa-check' : 'fa-ban',
                onConfirm: () => ejecutarAccionContenidoAjax(form, 'PATCH', 'Error al cambiar el estado del contenido.')
            });
        }

        function confirmarEliminarContenido(formId, tituloContenido, moduloTitulo = 'Módulo SIG') {
            const form = typeof formId === 'string' ? document.getElementById(formId) : formId;
            if (!form) return;

            // Primera advertencia
            window.abrirModalConfirmacion({
                tipo: 'warning',
                titulo: 'Advertencia 1 de 2: ¿Eliminar contenido?',
                descripcion: `Vas a eliminar este contenido del módulo "${moduloTitulo}". El módulo SIG padre no será eliminado.`,
                item: tituloContenido,
                itemTag: 'Contenido seleccionado',
                advertencia: 'Para evitar eliminaciones por error, deberás confirmar nuevamente en el siguiente paso.',
                btnTexto: 'Continuar (1/2)',
                btnIcon: 'fa-arrow-right',
                onConfirm: () => {
                    // Segunda advertencia definitiva
                    window.abrirModalConfirmacion({
                        tipo: 'danger',
                        titulo: 'Advertencia 2 de 2: Confirmación definitiva',
                        descripcion: '¿Estás completamente seguro de eliminar este contenido de forma permanente?',
                        item: tituloContenido,
                        itemTag: 'Eliminación irreversible',
                        advertencia: 'Esta acción NO se puede deshacer: se eliminará la tarjeta de contenido y todo su diseño visual de la base de datos.',
                        btnTexto: 'Sí, eliminar definitivamente',
                        btnIcon: 'fa-trash-alt',
                        onConfirm: () => ejecutarAccionContenidoAjax(form, 'DELETE', 'Error al eliminar el contenido.')
                    });
                }
            });
        }
    </script>
</x-sisig::layouts.editor>
