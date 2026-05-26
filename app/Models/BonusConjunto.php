<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BonusConjunto extends Model
{
    protected $table = 'bonus_conjunto';
    public $timestamps = false;
    protected $fillable = [
        'conjunto_id',
        'quantidade_pecas',
        'habilidade_id',
        'nivel_habilidade'
    ];
}
