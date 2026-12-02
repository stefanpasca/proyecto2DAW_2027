<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Opcion extends Model
{
    protected $table = 'opciones';
    public $timestamps = false;

    protected $fillable = ['pregunta_id', 'texto', 'es_correcta', 'orden'];

    /** es_correcta nunca se envia al navegador (evita trampas al convertir a JSON). */
    protected $hidden = ['es_correcta'];

    protected function casts(): array
    {
        return ['es_correcta' => 'boolean'];
    }

    public function pregunta(): BelongsTo
    {
        return $this->belongsTo(Pregunta::class, 'pregunta_id');
    }
}
