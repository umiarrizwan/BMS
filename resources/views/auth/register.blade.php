@extends('layouts.guest')

@section('content')
<h3 class="mb-3 text-center">Create Account</h3>

<form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name') }}" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email') }}" required>
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

   {{-- Profile Image --}}
    <div class="mb-3">
        <label class="form-label">Profile Image</label>
        <input type="file" name="profile_image" class="form-control @error('profile_image') is-invalid @enderror">
        @error('profile_image')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <small class="text-muted">Optional. JPEG, PNG, JPG, GIF, SVG up to 2MB.</small>
    </div>

    <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary w-100">Register</button>
</form>

<div class="mt-3 text-center">
    <a href="{{ route('login') }}">Already have an account? Login</a>
</div>
@endsection
