<?php

namespace Modules\SISIG\Entities;

use Illuminate\Database\Eloquent\Model;

class ModuloContenido extends Model
{
    protected $table = 'sisig_modulo_contenidos';

    protected $fillable = [
        'modulo_id',
        'titulo',
        'descripcion',
        'estado',
        'contenido_html',
        'canvas_state',
        'fondo_imagen',
        'fondo_opacidad',
        'user_id',
    ];

    /**
     * Convierte automáticamente el estado JSON del lienzo visual.
     */
    protected $casts = [
        'canvas_state' => 'array',
    ];

    /**
     * Módulo SIG al que pertenece este contenido (aporta logo, norma y estilos).
     */
    public function modulo()
    {
        return $this->belongsTo(Modulo::class, 'modulo_id', 'id');
    }

    /**
     * Usuario autor que registró el contenido.
     */
    public function autor()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    /**
     * Indica si el contenido ya cuenta con diseño HTML o estado de lienzo guardado.
     */
    public function tieneDiseno(): bool
    {
        return !empty(trim((string) $this->contenido_html)) || !empty($this->canvas_state);
    }
}
