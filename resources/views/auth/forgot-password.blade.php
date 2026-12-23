@extends('layouts.auth')
@section('title', 'Forgot Password')
@section('content')
<div class="auth-form">
    <h3 class="text-center fw-bold mb-1">Forgot your password?</h3>
    <p class="text-center text-muted small mb-4">Enter your account email and we will send you a reset link</p>
    @if(session('ok'))<div class="alert alert-success py-2 small">{{ session('ok') }}</div>@endif
    @error('email')<div class="alert alert-danger py-2 small">{{ $message }}</div>@enderror
    <form method="post" action="{{ route('password.email') }}">
        @csrf
        <label class="form-label small mb-1" for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control mb-3" placeholder="m@example.com" autocomplete="email" required>
        <button class="btn btn-dark w-100">Send reset link</button>
    </form>
    <p class="text-center small mt-3"><a href="{{ route('login') }}" class="text-dark">Back to login</a></p>
</div>
@endsection
