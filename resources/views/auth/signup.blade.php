@extends('layout.app')
@section('page_icon', './img/security.png')
@section('page_title', 'Sign-Up')
@section('body')
    <div class="non-bootstrap-container">
        <form method="post" action="{{ route("auth.signup.post") }}" class="to-do form">
            {{-- <form method="post" action="{{ route('index') }}" class="to-do"> --}}
            @csrf
            <div class="heading">
                <h2>Sign Up <img src="./img/security.png" alt=""></h2>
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
                <input type="text" name="name" value="{{ old("name") }}" placeholder="Username!">
                @error('name')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>
            <div class="add-task @error('email') input-form alert-danger @enderror">
                <input type="email" name="email" value="{{ old("email") }}" placeholder="Email!">
                @error('email')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>
            <div class="add-task @error('password') input-form alert-danger @enderror">
                <input type="password" name="password" placeholder="Password!">
                @error('password')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>
            <div class="add-task">
                <input type="password" name="password_confirmation" placeholder="Confirm Password!">
            </div>
            <div class="add-task @error('name') input-form alert-danger @enderror remember" id="another_login">
                <label for="policies" class="label">
                    <input type="hidden" name="policies" value="0">
                    <input type="checkbox" name="policies" value="1" id="policies" class="another_login">
                    Accept all policies.
                </label>
                @error('policies')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>
            <div class="add-task buttons" id="btns">
                <button type="submit">Sign Up</button>
                <button type="reset">Clear</button>
            </div>
            <div class="add-task ask-link" id="another_login">
                <a href="{{ route('login') }}" class="another_login">Already have an account?</a>
            </div>
        </form>
    </div>
@endsection
