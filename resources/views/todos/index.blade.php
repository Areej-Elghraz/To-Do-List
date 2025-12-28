@extends('layout.app')
@section('body')
<div class="non-bootstrap-container">
  <div class="to-do">
  <form action="{{ route("auth.logout") }}" method="post" class="heading user-data">
        @csrf
        <a href="{{ route('update-profile') }}" class="name">
            <h2> <img src="./img/unknown.png" alt=""> {{ auth()->user()->name }}</h2>
        </a>
        <button class="logout">Logout</button>
    </form>
  <div class="heading">
      <h2>To-Do List <img src="./img/to-do-list.png" alt=""></h2>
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
  <form class="add-task" action="{{ route("todos.store") }}" method="POST">
      @csrf
      <input type="text" name="task" placeholder="Add Your Task">
      <button type="submit">Add Task</button>
    </form>
    <ul id="tasks-container">
        <div class="add-task deleted-container">
            <a href="{{ route('todos.index-trashed') }}">
                <button class="deleted-btn">Deleted Tasks</button>
            </a>
        </div>
        @foreach ($todos as $task) 
            <li class="task-item" data-id="{{ $task->id }}">
                <form action="{{ route("todos.update", ['todo' => $task->id]) }}" method="POST" class="update-form">
                    @csrf
                    @method("PUT")
                    <i class="@if($task->completed) fa-solid fa-circle-check @else fa-regular fa-circle @endif"></i>
                    <input type="hidden" name="completed" value="0">
                    <input type="checkbox" name="completed" value="1" class="checkbox @if($task->completed) completed-checkbox  @endif" @checked($task->completed) hidden> 
                    <span class="@if($task->completed) completed @endif">{{ $task->task }}</span>
                    <button type="submit" class="task-update" hidden>Update</button>
                </form>
                <form action="{{ route("todos.destroy", ['todo' => $task->id]) }}" method="POST" class="delete-form">
                    @csrf
                    @method("DELETE")
                    <button onclick="return delete_task()">Delete</button>
                </form>
            </li>
        @endforeach
        @error('completed')
            <small class="error">{{ $message }}</small>
        @enderror
  </ul>
</div>
</div>
@endsection