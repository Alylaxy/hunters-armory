<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conjunto extends Model
{
    protected $table = 'conjuntos';
    public $timestamps = false;
    protected $fillable = [
        'nome'
    ];
}
