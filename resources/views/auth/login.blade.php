@extends('layout.app')
@section('page_icon', './img/security.png')
@section('page_title', 'Log-In')
@section('body')
    <div class="non-bootstrap-container">
        <form method="post" action="{{ route('auth.login.post') }}" class="to-do form">
            @csrf
            <div class="heading">
                <h2>Log In <img src="./img/security.png" alt=""></h2>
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
            <div class="add-task @error('email') input-form alert-danger @enderror">
                <input type="email" name="email"  value="{{ old('email') }}" placeholder="Email!">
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
            <div class="add-task @error('remember') input-form alert-danger @enderror remember" id="another_login">
                <label for="remember" class="label">
                    <input type="hidden" name="remember" value="0">
                    <input type="checkbox" name="remember" value="1" id="remember" class="another_login">
                    Remember Me.
                </label>
                @error('remember')
                    <small class="error">{{ $message }}</small>
                @enderror
            </div>
            <div class="add-task buttons" id="btns">
                <button type="submit">log In</button>
                <button type="reset">Clear</button>
            </div>
            <div class="add-task ask-link" id="another_login">
                {{-- <a href="{{ route('login') }}" class="another_login">Forget your password?</a> --}}
                <a href="{{ route("signup") }}" class="another_login">Are you have no account?</a>
            </div>
            {{-- <div class="add-task socials" id="another_login">
                <a href="https://google.com" class="another_login">
                    <i class="ri-google-fill"></i>
                </a>
                <a href="https://facebook.com" class="another_login">
                    <i class="ri-facebook-fill"></i>
                </a>
            </div> --}}
        </form>
    </div>
@endsection
