@extends('layouts.admin')
@section('title', $role->exists ? 'Edit Role' : 'Create New Role')
@section('header', 'Welcome')
@section('content')
@php($have = old('permissions', $role->permissions ?? []))
<div class="d-flex align-items-center gap-3 mb-4"><a class="text-success" href="{{ route('admin.roles') }}" aria-label="Back">@include('admin.partials.icon', ['i' => 'back', 'size' => 24])</a><div><h2 class="h-page">{{ $role->exists ? 'Edit Role' : 'Create New Role' }}</h2><div class="hint">Fill in the details below to {{ $role->exists ? 'update this' : 'create a' }} role</div></div></div>
<form method="post" action="{{ $role->exists ? route('admin.roles.update', $role) : route('admin.roles.store') }}" class="soft">@csrf @if($role->exists) @method('PUT') @endif
    <div class="card-w line mb-4"><h2 class="fs-5 d-flex align-items-center gap-2 mb-3"><span class="text-success lh-1">@include('admin.partials.icon', ['i' => 'shield'])</span>Role Information</h2>
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label s" for="name">Role Name *</label><input name="name" id="name" value="{{ old('name', $role->name) }}" class="form-control" maxlength="100" placeholder="Enter role name (e.g., Admin, Manager)" required><div class="hint">Choose a unique name for this role (e.g., "Admin", "Manager", "Staff")</div></div>
            <div class="col-md-6"><label class="form-label s" for="description">Description</label><textarea name="description" id="description" rows="3" class="form-control" maxlength="1000" placeholder="Describe the role and responsibilities">{{ old('description', $role->description) }}</textarea><div class="hint">Describe the purpose and responsibilities of this role</div></div>
            <div class="col-12"><label class="form-check mb-0"><input type="checkbox" class="form-check-input" name="is_active" value="1" @checked($errors->any() ? old('is_active') : $role->is_active)> Active Role</label><div class="hint">Inactive roles give no permissions and cannot be assigned to staff members</div></div>
        </div></div>
    <div class="card-w line mb-4"><h2 class="fs-5 d-flex align-items-center gap-2 mb-3"><span class="text-primary lh-1">@include('admin.partials.icon', ['i' => 'shield'])</span>Permissions</h2>
        <p class="small"><span class="pill blue me-2">Menu</span><strong class="fw-semibold">Menu Permissions</strong></p>
        <div class="scroll-x"><table class="lt" id="permission-table" style="background:#f9fafb">
            <thead><tr><th>Menu</th>@foreach(config('permissions.actions') as $label)<th class="text-center">{{ $label }}</th>@endforeach</tr></thead>
            <tbody>
            @foreach(config('permissions.menus') as $menu => $label)
                <tr><td class="fw-semibold py-2">{{ $label }}</td>@foreach(config('permissions.actions') as $action => $actionLabel)
                    <td class="text-center py-2"><input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $menu }}.{{ $action }}" aria-label="{{ $actionLabel }} {{ $label }}" @checked(in_array("$menu.$action", $have, true)) @if($menu === 'staff' && in_array($action, ['create', 'edit', 'delete'], true)) disabled @endif></td>
                @endforeach</tr>
            @endforeach
            </tbody>
        </table></div>
        <p class="hint mt-3 mb-0">Show puts the page in the menu, List opens it. Follow-ups, Send Plan and enquiry emails use the My Clients row. Only a full admin can create, edit or delete staff and roles.</p></div>
    <div class="d-flex justify-content-end gap-2"><a class="b gray3 rounded-2" href="{{ route('admin.roles') }}">Cancel</a><button class="b green rounded-2">{{ $role->exists ? 'Save Changes' : 'Create Role' }}</button></div>
</form>
@endsection
