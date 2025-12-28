@extends('layout.app')
@section('page_icon', './img/security.png')
@section('page_title', 'Sign-Up')
@section('body')
    <div class="non-bootstrap-container">
        <div class="to-do form">
            {{-- <form method="post" action="{{ route('index') }}" class="to-do"> --}}
            <form action="{{ route("auth.logout") }}" method="post" class="heading user-data">
                @csrf
                <a href="{{ route('todos.index') }}" class="name">
                    <h2><img src="./img/to-do-list.png" alt=""> To-Do List</h2>
                </a>
                <button class="logout">Logout</button>
            </form>
            <form method="post" action="{{ route("auth.update-profile") }}">
                @csrf
                @method("PUT")
                <div class="heading">
                    <h2>Update Profile <img src="./img/security.png" alt=""></h2>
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
                <div class="add-task @error('name') input-form alert-danger @enderror">
                    <input type="text" name="name" value="{{ old("name") ?? auth()->user()->name }}" placeholder="Username!">
                    @error('name')
                        <small class="error">{{ $message }}</small>
                    @enderror
                </div>
                <div class="add-task @error('email') input-form alert-danger @enderror">
                    <input type="email" name="email" value="{{ old("email") ?? auth()->user()->email }}" placeholder="Email!">
                    @error('email')
                        <small class="error">{{ $message }}</small>
                    @enderror
                </div>
                <div class="add-task buttons" id="btns">
                    <button type="submit">Update</button>
                    <button type="reset">Clear</button>
                </div>
                <div class="add-task ask-link" id="another_login">
                    <a href="{{ route('change-password') }}" class="another_login">Change Password?</a>
                </div>
            </form>
        </div>
    </div>
@endsection
