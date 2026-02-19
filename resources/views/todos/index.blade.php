<!DOCTYPE html>
<html>
<head>
    <title>Todo App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h2 class="text-center mb-4">Laravel Todo App (SQLite)</h2>

    <!-- Error Messages -->
    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <!-- Add Form -->
    <form action="{{ route('todos.store') }}" method="POST" class="d-flex mb-4">
        @csrf
        <input type="text" name="title" class="form-control me-2" placeholder="Enter task...">
        <button class="btn btn-primary">Add</button>
    </form>

    <!-- Todo List -->
    <ul class="list-group">
        @forelse($todos as $todo)
        <li class="list-group-item d-flex justify-content-between align-items-center">
            @if($todo->completed)
                <span class="text-decoration-line-through text-muted">{{ $todo->title }}</span>
            @else
                {{ $todo->title }}
            @endif

            <div>
                @if(!$todo->completed)
                <a href="{{ route('todos.complete', $todo->id) }}" class="btn btn-success btn-sm">Done</a>
                @endif
                <a href="{{ route('todos.delete', $todo->id) }}" class="btn btn-danger btn-sm">Delete</a>
            </div>
        </li>
        @empty
        <li class="list-group-item text-center text-muted">No tasks yet 😴</li>
        @endforelse
    </ul>

</div>

</body>
</html>
