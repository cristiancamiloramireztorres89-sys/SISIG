<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crea la tabla sisig_modulo_contenidos vinculada a sisig_modulos
     * y migra cualquier contenido existente guardado directamente en sisig_modulos.
     */
    public function up(): void
    {
        if (!Schema::hasTable('sisig_modulo_contenidos')) {
            Schema::create('sisig_modulo_contenidos', function (Blueprint $table) {
                $table->id();
                $table->foreignId('modulo_id')
                      ->constrained('sisig_modulos')
                      ->onDelete('cascade');
                $table->string('titulo');
                $table->text('descripcion')->nullable();
                $table->enum('estado', ['publicado', 'revision', 'inactivo'])->default('revision');
                $table->longText('contenido_html')->nullable();
                $table->longText('canvas_state')->nullable();
                $table->string('fondo_imagen')->nullable();
                $table->integer('fondo_opacidad')->default(20);
                $table->unsignedBigInteger('user_id')->nullable();
                $table->timestamps();
            });
        }

        // Migrar contenido heredado de sisig_modulos si existe alguno con HTML o canvas_state
        if (Schema::hasTable('sisig_modulos')) {
            $modulos = DB::table('sisig_modulos')->get();
            foreach ($modulos as $modulo) {
                $tieneHtml = !empty(trim((string) ($modulo->contenido_html ?? '')));
                $tieneCanvas = !empty($modulo->canvas_state) && $modulo->canvas_state !== 'null';

                if ($tieneHtml || $tieneCanvas) {
                    $yaMigrado = DB::table('sisig_modulo_contenidos')
                        ->where('modulo_id', $modulo->id)
                        ->exists();

                    if (!$yaMigrado) {
                        DB::table('sisig_modulo_contenidos')->insert([
                            'modulo_id'      => $modulo->id,
                            'titulo'         => $modulo->titulo,
                            'descripcion'    => $modulo->descripcion,
                            'estado'         => $modulo->estado ?? 'revision',
                            'contenido_html' => $modulo->contenido_html ?? null,
                            'canvas_state'   => $modulo->canvas_state ?? null,
                            'fondo_imagen'   => $modulo->fondo_imagen ?? null,
                            'fondo_opacidad' => $modulo->fondo_opacidad ?? 20,
                            'created_at'     => $modulo->created_at ?? now(),
                            'updated_at'     => $modulo->updated_at ?? now(),
                        ]);
                    }
                }
            }
        }
    }

    /**
     * Revierte la creación de la tabla sisig_modulo_contenidos.
     */
    public function down(): void
    {
        Schema::dropIfExists('sisig_modulo_contenidos');
    }
};
