<?php

namespace App\Http\Controllers;

use App\Models\Atividade;
use Illuminate\Http\Request;

class AtividadeController extends Controller
{
    public function index() 
    {
        // Busca todas as atividades do banco de dados
        $atividades = Atividade::all();

        // Envia para a view 'home'
        return view('home', compact('atividades'));
    }
    public function store(Request $request) 
{
    // Validação simples
    $request->validate([
        'titulo' => 'required|min:3'
    ]);

    // Salva no banco de dados usando o Model
    Atividade::create($request->all());

    return redirect()->back();
}
public function destroy($id) 
{
    // Encontra a atividade pelo ID ou retorna erro 404 se não existir
    $atividade = Atividade::findOrFail($id);
    
    // Deleta do banco
    $atividade->delete();

    return redirect()->back();
}
public function check($id)
{
    $atividade = Atividade::findOrFail($id);
    $atividade->concluida = !$atividade->concluida; // Inverte o status
    $atividade->save();

    return redirect()->back();
}
}