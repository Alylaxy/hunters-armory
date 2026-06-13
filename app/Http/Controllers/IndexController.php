<?php

namespace App\Http\Controllers;

use App\Models\Habilidade;
use Illuminate\Database\Eloquent\Collection;

class IndexController extends Controller
{
    protected Collection $habilidades;
    protected Habilidade $modelHabilidades;
    public function __construct(Habilidade $habilidades)
    {
        $this->modelHabilidades = $habilidades;
        $this->habilidades = $this->modelHabilidades->all();
    }
    public function index()
    {
        $habilidades = $this->habilidades;
        return view('index', compact('habilidades'));
    }
}
