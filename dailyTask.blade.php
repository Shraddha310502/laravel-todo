<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>


</head>
<body class="bg-dark ">
    <h1 class="text-center mt-4 text-white">To Do List</h1>
    <div class="container ">
        <div class="row">
            <div class="col-sm-3"></div>
            
            <div class="col-sm-6  mt-5 bg-light p-4 rounded">
                @if (session('success'))
                <div class="alert alert-success">{{ session('success')}}</div>
                @endif
                <form action="{{ isset($editTodo) ? route('todo.update', $editTodo->id) : route('todo.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="">Enter Task</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name"
                         value="{{ isset($editTodo) ? $editTodo->name : old('name') }}">
                    </div>
                 

                    <div class="mb-3 mt-4 text-center">
                         <button type="submit" class="btn btn-{{ isset($editTodo) ? 'warning' : 'primary' }}">
            {{ isset($editTodo) ? 'Update' : 'Add' }}
        </button>
                    </div>

                </form>
            </div>
            
            <div class="col-sm-3"></div>
        </div>
    </div>

    <div class="show">
        <div class="container mt-5">
            <div class="row">
                <div class="col-sm-3"></div>
                <div class="col-sm-6">
                    <table class="table table-bordered table-striped bg-light">
                        <thead>
                            <tr>
                                <th>Id</th>
                                <th>Task Name</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($todos as $todo)
                            <tr>
                                <td>{{$todo->id}}</td>
                                <td>{{$todo->name}}</td>
                                <td><div class="btn-group">
                                    <a href="{{url('/todo/edit/'.$todo->id)}}" class="btn btn-primary btn-sm">Edit</a>
                                    <a href="{{url('/tododelete/'.$todo->id)}}" class="btn btn-danger btn-sm">Delete</a>
                                </div></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-center">No Tasks Available</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="col-sm-3"></div>
            </div>
        </div>
    </div>
</body>
</html>