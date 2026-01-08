@extends('layouts.app')

@section('content')
<section class="py-5 my-5">
    <div class="containter text-center mt-3 pt-5">
        <h2 class="font-weight-bold mb-3">Register</h2>
        
    </div>

    <div class="container mx-auto">
        <form action="{{route('register')}}" id="register-form" method="POST">

            @csrf

            {{-- name --}}
            <div class="form-group">
                <label for="">Name</label>
                <input type="text" value="{{old('name')}}" class="form-control" id="register-name" name="name" placeholder="Name" required>

                @error('name')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- email --}}
            <div class="form-group">
                <label for="">Email</label>
                <input type="text" class="form-control" id="register-email" name="email" value="{{old('email')}}" placeholder="Email" required>

                @error('email')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- password --}}
            <div class="form-group">
                <label for="">Password</label>
                <input type="password" class="form-control" id="register-password" name="password" placeholder="Password" required>

                @error('password')
                <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- confirm-password --}}
            <div class="form-group">
                <label for="">Confirm Password</label>
                <input type="password" class="form-control" id="register-confirm-password" name="password_confirmation" placeholder="confirm-password" required>
            </div>

            {{-- submit --}}
            <div class="form-group">
                <input type="submit" class="btn" id="register-btn" name="register" value="Register">
            </div>

            {{-- login link --}}
            <div class="form-group">
                <a href="{{route('login')}}" id="login-url" class="btn">Do you have an account? Login</a>
            </div>
        </form>
    </div>
</section>
@endsection
