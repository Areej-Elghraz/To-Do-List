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
            <form method="post" action="{{ route("auth.change-password") }}">
                @csrf
                @method('put')
                <div class="heading">
                    <h2>Change Password <img src="./img/security.png" alt=""></h2>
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
                <div class="add-task @error('current_password') input-form alert-danger @enderror">
                    <input type="password" name="current_password" placeholder="current_password!">
                    @error('current_password')
                        <small class="error">{{ $message }}</small>
                    @enderror
                </div>
                <div class="add-task @error('new_password') input-form alert-danger @enderror">
                    <input type="password" name="new_password" placeholder="new_password!">
                    @error('new_password')
                        <small class="error">{{ $message }}</small>
                    @enderror
                </div>
                <div class="add-task">
                    <input type="password" name="new_password_confirmation" placeholder="Confirm Password!">
                </div>
                <div class="add-task buttons" id="btns">
                    <button type="submit">Update</button>
                    <button type="reset">Clear</button>
                </div>
                <div class="add-task ask-link" id="another_login">
                    <a href="{{ route('update-profile') }}" class="another_login">Back to profile?</a>
                </div>
            </form>
        </form>
    </div>
@endsection
