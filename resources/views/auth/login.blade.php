@extends('layouts.app')

@section('content')
<section class="py-5 my-5">
    <div class="container text-center mt-3 pt-5">
        <h2 class="font-weight-bold mb-3">Log In</h2>
    </div>

    <div class="container mx-auto">
        {{-- Display Validation Errors --}}
        @if ($errors->any())
            <p class="text-center text-danger">
                {{ $errors->first() }}
            </p>
        @endif

        {{-- Login Form --}}
        <form method="POST" action="{{ route('login') }}" id="login-form">
            @csrf

            <div class="form-group">
                <label for="login-email">Email</label>
                <input type="email"
                       class="form-control"
                       id="login-email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="Email"
                       required
                       autofocus>
            </div>

            <div class="form-group">
                <label for="login-password">Password</label>
                <input type="password"
                       class="form-control"
                       id="login-password"
                       name="password"
                       placeholder="Password"
                       required>
            </div>

            <div class="form-group mt-3">
                <input type="submit" class="btn" id="login-btn" value="Login">
            </div>

            <div class="form-group mt-2 text-center">
                <a href="{{ route('register') }}" id="register-url" class="btn btn-link">
                    Don't have an account? Register
                </a>
            </div>
        </form>
    </div>
</section>
@endsection
