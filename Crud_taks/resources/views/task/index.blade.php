<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Listagem de Task</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-12 mt-5 mb-5">
                <div class="border-bottom d-flex justify-content-between align-items-center">
                    <h2>Listagem de task</h2>
                    <a href="{{route('task.create')}} " class="btn btn-primary">Cadastrar task</a> {{-- redireciona corretamente para o que a rota esta servindo --}} 
                </div>  

                @if (@session('success')) {{-- session se comunica diretamente com o with deixado pela tela "anterior" session (flash data) --}}
                    <div class="alert alert-success" role="alert">
                        {{session('success')}}
                    </div>
                @endif
                @if (@session('error'))
                    <div class="alert alert-danger" role="alert">
                        {{session('error')}}
                    </div>
                @endif
                
                <table class="table table-hover table-striped mt-5">
                    <thead>
                         <tr>
                            <th>Nome</th>
                            <th>Descrição</th>
                            <th>Ações</th>
                         </tr>
                    </thead>
                    <tbody>
                        @foreach ($tasks as $task) {{-- percorre todas as informações recebidas da rota task.index e separa uma por uma  --}}
                            <td>{{$task->name}}</td>
                            <td>{{$task->description}}</td>
                            <td class="d-flex justify-content-start gap-3">{{--  ambos chamam a rota para fazer seu serviço, mas passando como parametro o id da task --}}
                                <a href="{{route('task.edit',$task->id)}}" class="btn btn-success">Editar</a>
                                <form action="{{route('task.destroy',$task->id)}}" method="post"> {{-- obrigatoriamente o form html precisa passar metodo post e logo em seguida o php reescreve com o metodo correto --}}
                                    @csrf @method('DELETE')
                                    <button class="btn btn-danger">Excluir</button>

                                </form>
                            </td>
                            
                        @endforeach
                    </tbody>

                </table>

            </div>
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

</body>
</html>