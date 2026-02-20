<?php

namespace App\Http\Controllers;

use App\Models\task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() //por padrão ao iniciar o sistema já executa function index
    {
        $tasks = task::all(); // busca no banco de dados todas as linhas atraves do all() e armazena em task

        return view('task.index',['tasks'=> $tasks]); // redireciona para a view index com o dicionario das tasks
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('task.create'); //apenas redirecionamento 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $task = task::create([
            'name' => $request['name'],
            'description' => $request['description'],
        ]); // executa o metodo create dentro de task(tabela) utilizando $request elementos trazidos do form

        if($task)
            {
                return redirect()-> route('task.index')->with('success','task cadastrada com sucesso'); //redirect função que redireciona para outra ROTA
            }
        else
            {
                return redirect()-> route('task.index')->with('error','deu bo para cadastrar');     //with leva uma mensagem temporaria somente para a proxima tela no session           
            };
    }

    /**
     * Display the specified resource.
     */
    public function show(task $task)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(task $task)
    {
        return view('task.update',['task'=>$task]); //redireciona para tela de update com a task que será editada
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, task $task)
    {
        $update = $task->update([
            'name' => $request['name'],
            'description' => $request['description'],
        ]); // AQUELE elemento task que sera atualizado -> leva o metodo update, que atualiza todas as tabelas listadas,update busca o item informado no bd e atualiza os campos informados

        if($update)
            {
                return redirect()-> route('task.index')->with('success','task atualizada com sucesso');
            }
        else
            {
                return redirect()-> route('task.index')->with('error','deu bo para atualizar');                
            };
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(task $task)
    {
        $delete = $task->delete(); // metodo delete o mais simples possivel kkk

        if($delete)
            {
                return redirect()-> route('task.index')->with('success','task apagada com sucesso');
            }
        else
            {
                return redirect()-> route('task.index')->with('error','deu bo para apagar');                
            };
    }
}

// prestar atenção com a comunicação das rotas, funcionando através de roda de redirecionamento e de funcionalidade