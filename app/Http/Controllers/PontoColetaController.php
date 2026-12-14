<?php

namespace App\Http\Controllers;

use App\Models\PontoColeta;
use Illuminate\Http\Request;

class PontoColetaController extends Controller
{
    public function index()
    {
        $pontos = PontoColeta::withSum('descartes', 'peso_kg')->latest()->get();
        return view('pontos.index', compact('pontos'));
    }   

    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:100',
            'bairro' => 'required|string|max:100',
            'tipo_residuo' => 'required|string|max:50',
        ]);

        PontoColeta::create($dados);
        return redirect()->route('pontos.index');
    }
}
