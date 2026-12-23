@extends('layouts.admin')
@section('title', 'Change Password')
@section('content')
<form method="post" action="{{ $action }}" class="card-w">@csrf @method('PUT')
    <h2 class="mb-3">Change Password for: {{ $name }}</h2>
    <label class="form-label" for="password">New Password</label>
    <input type="password" name="password" id="password" class="form-control" minlength="8" autocomplete="new-password" placeholder="Enter new password" aria-describedby="pw-hint" required>
    <div class="hint mb-3" id="pw-hint">Password must be at least 8 characters long</div>
    <label class="form-label" for="password_confirmation">Confirm Password</label>
    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" minlength="8" autocomplete="new-password" placeholder="Re-enter new password" required>
    <div class="d-flex justify-content-end gap-2 mt-3"><a href="{{ $back }}" class="b gray3">Cancel</a><button class="b red">Change Password</button></div>
</form>
@endsection
