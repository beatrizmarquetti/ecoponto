<?php

namespace App\Http\Controllers;

use App\Models\Descarte;
use App\Models\PontoColeta;
use Illuminate\Http\Request;

class DescarteController extends Controller
{
    public function store(Request $request, PontoColeta $ponto)
    {
        $dados = $request->validate([
            'cidadao_nome' => 'required|string|max:100',
            'peso_kg' => 'required|numeric|gt:0',
        ]);

        if (! $ponto->ativo) {
            return back()
                ->withErrors(['ponto' => 'Este ponto está inativo e não recebe descartes.'])
                ->withInput();
        }

        $ponto->descartes()->create($dados);

        return redirect()->route('pontos.index');
    }
}
