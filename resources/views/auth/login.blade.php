@extends('layouts.auth')
@section('title', 'Login')
@section('content')
<div class="auth-form">
    <h3 class="text-center fw-bold mb-1">Login to your account</h3>
    <p class="text-center text-muted small mb-4">Enter your email below to login to your account</p>

    @if(session('ok'))<div class="alert alert-success py-2 small">{{ session('ok') }}</div>@endif
    @error('email')
        <div class="alert alert-danger py-2 small">{{ $message }}</div>
    @enderror

    <form method="post" action="{{ route('login.post') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label small mb-1">Email</label>
            <input type="text" inputmode="email" autocomplete="username" autocapitalize="none" name="email" value="{{ old('email') }}" class="form-control" placeholder="m@example.com" required>
        </div>
        <div class="mb-3">
            <label class="form-label small mb-1">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button class="btn btn-dark w-100">Login</button>
    </form>

    <p class="text-center small mt-3 mb-2"><a href="{{ route('password.request') }}" class="text-dark">Forgot Password?</a></p>
    <p class="text-center small mb-0">Don't have an account? <a href="{{ route('tutor.register') }}" class="text-dark">Sign up</a></p>
</div>
@endsection
