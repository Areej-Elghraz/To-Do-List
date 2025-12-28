@extends('layout.app')
@section('body')
<div class="non-bootstrap-container">
    <div class="to-do">
        <form action="{{ route("auth.logout") }}" method="post" class="heading user-data">
            @csrf
            <a href="{{ route('todos.index') }}" class="name">
                <h2><img src="./img/to-do-list.png" alt=""> To-Do List</h2>
            </a>
            <button class="logout">Logout</button>
        </form>
        <div class="heading">
            <h2>Deleted Tasks <img src="./img/to-do-list.png" alt=""></h2>
            <div class="btn">
                <div class="change-color" data-color="#ff416c">
                    <ul class="colors">
                        <li data-color="#a8ff78"></li>
                        <li data-color="#59c173"></li>
                        <li  data-color="#fdc830"></li>
                        <li data-color="#2980b9"></li>
                        <li data-color="#6441a5"></li>
                        <li class="active" data-color="#ff416c"></li>
                    </ul>
                </div>
                <div class="theme">
                    <i class="ri-sun-fill sun"></i>
                    <i class="ri-moon-clear-fill moon"></i>
                </div>
            </div>
        </div>
        <ul id="tasks-container">
            <form action="{{ route('todos.delete-all') }}" method="post" class="add-task deleted-container">
                @csrf
                @method('DELETE')
                <button class="deleted-btn" onclick="return delete_task_permanently()">Delete All Tasks</button>
            </form>
            @foreach ($todos as $task) 
            <li class="task-item" data-id="{{ $task->id }}">
                    <div class="update-form">
                        <i class="@if($task->completed) fa-solid fa-circle-check @else fa-regular fa-circle @endif"></i>
                        <span class="@if($task->completed) completed @endif">{{ $task->task }}</span>
                        <button type="submit" class="task-update" hidden>Update</button>
                    </div>
                    <div class="delete-form">
                        <form action="{{ route('todos.restore', ['id' => $task->id]) }}" method="POST">
                            @csrf
                            @method("PUT")
                            <button onclick="return restore_task()">Restore</button>
                        </form>
                        <form action="{{ route('todos.force-delete', ['id' => $task->id]) }}" method="POST">
                            @csrf
                            @method("DELETE")
                            <button onclick="return delete_task_permanently()">Delete</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</div>
@endsection