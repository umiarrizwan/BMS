@extends('layouts.guest')

@section('content')
    <h3 class="mb-3 text-center">Member Login</h3>

    <!-- Flash messages -->
    @if(session('status'))
        <div class="alert alert-info">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('member.login.store') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}" required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input id="password" type="password" name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" name="remember" class="form-check-input" id="remember">
            <label class="form-check-label" for="remember">Remember me</label>
        </div>

        <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
<div class="mt-3 text-center d-flex justify-content-center gap-3">
    <!-- Google Login -->
    <a href="{{ route('member.google.redirect') }}" class="social-icon google-icon">
        <img src="https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg" 
             alt="Google Login" width="40" height="40">
    </a>

    <!-- Facebook Login -->
    <a href="{{ route('member.facebook.redirect') }}" class="social-icon facebook-icon">
        <img src="https://upload.wikimedia.org/wikipedia/commons/0/05/Facebook_Logo_%282019%29.png" 
             alt="Facebook Login" width="40" height="40">
    </a>
</div>

<style>
    .social-icon {
        display: inline-block;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        overflow: hidden;
        transition: transform 0.2s, box-shadow 0.2s;
        cursor: pointer;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .social-icon img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .social-icon:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 15px rgba(0,0,0,0.2);
    }

    .google-icon {
        background: #fff;
        padding: 5px;
    }

    .facebook-icon {
        background: #fff;
        padding: 5px;
    }
</style>



    <!-- Extra links -->
    <div class="mt-3 text-center">
  
        @if (Route::has('register'))
            <a href="{{ route('register') }}" class="d-block">Don’t have an account? Sign up</a>
        @endif
       
    </div>


<!-- Your page content -->
<div class="content">
    <!-- other content of your login page -->
</div>

<!-- Admin Login at the bottom -->
<div class="text-center mt-5 mb-3">
    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Admin Login</a>
</div>
@endsection
