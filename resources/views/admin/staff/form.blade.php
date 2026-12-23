@extends('layouts.admin')
@section('title', $user->exists ? 'Edit Staff Member' : 'Create New Staff Member')
@section('header', 'Welcome')
@section('content')
@php($chosen = array_map('intval', old('roles', $user->exists ? $user->roles->modelKeys() : [])))
<div class="d-flex align-items-center gap-3 mb-4"><a href="{{ $user->exists ? route('admin.staff.show', $user) : route('admin.staff') }}" aria-label="Back">@include('admin.partials.icon', ['i' => 'back', 'size' => 24])</a><div><h2 class="h-page">{{ $user->exists ? 'Edit Staff Member' : 'Create New Staff Member' }}</h2><div class="hint">Fill in the details below to {{ $user->exists ? 'update this' : 'create a' }} staff member</div></div></div>
<form method="post" action="{{ $user->exists ? route('admin.staff.update', $user) : route('admin.staff.store') }}" class="soft">@csrf @if($user->exists) @method('PUT') @endif
    <div class="card-w line mb-4"><h2 class="fs-5 d-flex align-items-center gap-2 mb-3"><span class="text-primary lh-1">@include('admin.partials.icon', ['i' => 'user'])</span>User Account Information</h2>
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label s" for="username">Username (for login)</label><input name="username" id="username" value="{{ old('username', $user->username) }}" class="form-control" maxlength="60" autocomplete="off" pattern="[A-Za-z0-9_\-]+" title="Letters, numbers, - and _ only"><div class="hint">Used for login. Leave blank to log in with the email.</div></div>
            <div class="col-md-6"><label class="form-label s" for="email">Email *</label><input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="form-control" autocomplete="off" required></div>
            @unless($user->exists)
                <div class="col-md-6"><label class="form-label s" for="password">Password *</label><input type="password" name="password" id="password" class="form-control" minlength="8" autocomplete="new-password" required></div>
                <div class="col-md-6"><label class="form-label s" for="password_confirmation">Confirm Password *</label><input type="password" name="password_confirmation" id="password_confirmation" class="form-control" minlength="8" autocomplete="new-password" required></div>
            @endunless
        </div></div>
    <div class="card-w line mb-4"><h2 class="fs-5 d-flex align-items-center gap-2 mb-3"><span class="text-success lh-1">@include('admin.partials.icon', ['i' => 'users'])</span>Staff Information</h2>
        <div class="row g-3">
            @foreach([['name', 'Full Name *', 'text', 'Enter full name'], ['phone', 'Phone Number *', 'text', 'Enter phone number'], ['department', 'Department', 'text', 'Enter department'], ['position', 'Position', 'text', 'Enter position'], ['hire_date', 'Hire Date', 'date', ''], ['salary', 'Salary', 'number', 'Enter salary amount']] as [$name, $label, $type, $ph])
                <div class="col-md-6"><label class="form-label s" for="{{ $name }}">{{ $label }}</label><input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" value="{{ old($name, $name === 'hire_date' ? $user->hire_date?->format('Y-m-d') : $user->$name) }}" class="form-control" placeholder="{{ $ph }}" @if($type === 'number') min="0" step="0.01" @endif @required(str_ends_with($label, '*'))></div>
            @endforeach
            <div class="col-md-6"><label class="form-label s" for="status">Status *</label><select name="status" id="status" class="form-select">@foreach(['Active', 'Inactive', 'Suspended'] as $s)<option @selected(old('status', $user->status) === $s)>{{ $s }}</option>@endforeach</select></div>
            <div class="col-md-6"><label class="form-label s" for="roles">Assigned Roles</label><select name="roles[]" id="roles" class="form-select" multiple size="4">@foreach($roles as $r)<option value="{{ $r->id }}" @selected(in_array($r->id, $chosen, true))>{{ $r->name }}</option>@endforeach</select><div class="hint">Hold Ctrl (or Cmd on Mac) to select multiple roles</div></div>
            <div class="col-12"><label class="form-label s" for="notes">Additional Notes</label><textarea name="notes" id="notes" rows="3" class="form-control" maxlength="2000" placeholder="Enter any additional notes">{{ old('notes', $user->notes) }}</textarea></div>
        </div></div>
    <div class="d-flex justify-content-end gap-2"><a class="b gray3 rounded-2" href="{{ route('admin.staff') }}">Cancel</a><button class="b blue6 rounded-2">{{ $user->exists ? 'Save Changes' : 'Create Staff Member' }}</button></div>
</form>
@endsection
