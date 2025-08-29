<?php

namespace App\Http\Controllers;

use App\Models\Tarefa;
use Illuminate\Http\Request;

class TarefaController extends Controller
{
    // Mostrar todas as tarefas
    public function index()
    {
        $tarefas = Tarefa::all();
        return view('tarefas.index', compact('tarefas'));
    }

    // Formulário para criar nova tarefa
    public function create()
    {
        return view('tarefas.create');
    }

    // Salvar tarefa nova
    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required',
            'descricao' => 'nullable',
            'concluida' => 'boolean'
        ]);

        Tarefa::create($request->all());
        return redirect()->route('tarefas.index')->with('success', 'Tarefa criada!');
    }

    // Mostrar uma tarefa
    public function show(Tarefa $tarefa)
    {
        return view('tarefas.show', compact('tarefa'));
    }

    // Formulário para editar tarefa
    public function edit(Tarefa $tarefa)
    {
        return view('tarefas.edit', compact('tarefa'));
    }

    // Atualizar tarefa
    public function update(Request $request, Tarefa $tarefa)
    {
        $request->validate([
            'titulo' => 'required',
            'descricao' => 'nullable',
            'concluida' => 'boolean'
        ]);

        $tarefa->update($request->all());
        return redirect()->route('tarefas.index')->with('success', 'Tarefa atualizada!');
    }

    // Deletar tarefa
    public function destroy(Tarefa $tarefa)
    {
        $tarefa->delete();
        return redirect()->route('tarefas.index')->with('success', 'Tarefa excluída!');
    }

    // Alterna o status de conclusão da tarefa
    public function toggleConcluida(Tarefa $tarefa)
    {
        $tarefa->concluida = !$tarefa->concluida;
        $tarefa->save();

        return redirect()->route('tarefas.index')->with('success', 'Status da tarefa atualizado!');
    }
}
