<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Habilidade extends Model
{
    protected $table = 'habilidades';
    public $timestamps = false;
    protected $fillable = [
        'nome',
        'max_lvl',
        'secret_max_lvl'
    ];
}
