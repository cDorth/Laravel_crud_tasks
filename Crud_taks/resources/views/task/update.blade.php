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
                    <h2>Editar task: {{$task->name}}</h2>
                    <a href="{{route('task.index')}}" class="btn btn-primary">Cadastrar task</a>
                </div>      
                
                <form action="{{route('task.update', $task->id)}}" method="POST">
                    @csrf @method('PUT')

                    <div class="form_group mt-3">
                        <label for="name">Nome da Task</label>
                        <input type="text" id="name" name="name" class="form-control" value="{{$task->name}}"> {{-- value desta maneira deixa previamente preenchido com as informações da $task --}}
                    </div>
                    <div class="form_group mt-3">
                        <label for="descricao">Descrição da task</label>
                        <input type="text" id="descricao" name="description" class="form-control" value="{{$task->description}}">
                    </div>
                    <div class="form_group mt-3">
                        <button class="btn btn-primary">Atualizar Task</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

</body>
</html>