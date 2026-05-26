<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Armadura extends Model
{
    protected $table = 'armaduras';
    public $timestamps = false;
    protected $fillable = [
        'nome',
        'tipo',
        'rank',
        'defesa',
        'habilidade_1_id',
        'nivel_habilidade_1',
        'habilidade_2_id',
        'nivel_habilidade_2',
        'conjunto_id'
    ];

    public function habilidade1(): BelongsTo
    {
        return $this->belongsTo(Habilidade::class, 'habilidade_1_id');
    }

    public function habilidade2(): BelongsTo
    {
        return $this->belongsTo(Habilidade::class, 'habilidade_2_id');
    }

    public function conjunto(): BelongsTo
    {
        return $this->belongsTo(Conjunto::class, 'conjunto_id');
    }
}
