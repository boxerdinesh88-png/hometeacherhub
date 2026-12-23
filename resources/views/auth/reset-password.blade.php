@extends('layouts.auth')
@section('title', 'Reset Password')
@section('content')
<div class="auth-form">
    <h3 class="text-center fw-bold mb-4">Choose a new password</h3>
    @foreach($errors->all() as $message)<div class="alert alert-danger py-2 small">{{ $message }}</div>@endforeach
    <form method="post" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <label class="form-label small mb-1" for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email', $email) }}" class="form-control mb-3" autocomplete="email" required>
        <label class="form-label small mb-1" for="password">New password (at least 8 characters)</label>
        <input type="password" id="password" name="password" class="form-control mb-3" minlength="8" autocomplete="new-password" required>
        <label class="form-label small mb-1" for="confirm">Confirm new password</label>
        <input type="password" id="confirm" name="password_confirmation" class="form-control mb-3" minlength="8" autocomplete="new-password" required>
        <button class="btn btn-dark w-100">Change password</button>
    </form>
    <p class="text-center small mt-3"><a href="{{ route('password.request') }}" class="text-dark">Request a new link</a></p>
</div>
@endsection
