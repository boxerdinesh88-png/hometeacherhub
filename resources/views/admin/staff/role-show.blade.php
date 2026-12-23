@extends('layouts.admin')
@section('title', 'Role Details: '.$role->name)
@section('header', 'Welcome')
@section('content')
@php($labels = $role->permissionLabels())
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div class="d-flex align-items-center gap-3"><a class="text-success" href="{{ route('admin.roles') }}" aria-label="Back">@include('admin.partials.icon', ['i' => 'back', 'size' => 24])</a><div><h2 class="h-page">{{ $role->name }}</h2><div class="hint">Role Details</div></div></div>
    <div class="d-flex gap-2">@can('staff.edit')<a class="b green rounded-2" href="{{ route('admin.roles.edit', $role) }}">@include('admin.partials.icon', ['i' => 'edit', 'size' => 16])Edit</a>@endcan
        @can('staff.delete')<form method="post" action="{{ route('admin.roles.destroy', $role) }}" data-confirm="Delete the role {{ $role->name }}? {{ $staff->count() }} staff members will lose its permissions.">@csrf @method('DELETE')<button class="b red6 rounded-2">@include('admin.partials.icon', ['i' => 'trash', 'size' => 16])Delete</button></form>@endcan</div>
</div>
<div class="row g-4">
    <div class="col-lg-8 d-grid gap-4 align-content-start">
        <div class="card-w"><h2 class="mb-3">Role Information</h2><div class="hint">Description</div><p style="white-space:pre-line">{{ $role->description ?: 'No description' }}</p><div class="hint">Status</div>@include('admin.partials.status', ['status' => $role->is_active ? 'Active' : 'Inactive'])</div>
        <div class="card-w"><h2 class="mb-3">Assigned Permissions</h2>@forelse($labels as $p)<span class="pill green mb-2">{{ $p }}</span> @empty<span class="hint">No permissions</span>@endforelse</div>
        <div class="card-w p-0 scroll-x"><h2 class="p-4 mb-0">Staff Members with This Role</h2><table class="lt"><thead><tr>@foreach(['Actions', 'Name', 'Email', 'Department', 'Status'] as $h)<th>{{ $h }}</th>@endforeach</tr></thead><tbody>
            @forelse($staff as $u)<tr><td><a class="act" href="{{ route('admin.staff.show', $u) }}">View</a></td><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->department ?: '—' }}</td><td>@include('admin.partials.status', ['status' => $u->status])</td></tr>
            @empty<tr><td colspan="5" class="text-center text-secondary">Nobody has this role yet.</td></tr>@endforelse</tbody></table></div>
    </div>
    <div class="col-lg-4 d-grid gap-4 align-content-start">
        <div class="card-w text-center"><span class="avatar lg green">{{ mb_strtoupper(mb_substr($role->name, 0, 1)) }}</span><h3 class="h5 mt-3 mb-0">{{ $role->name }}</h3></div>
        <div class="card-w small"><h3 class="h5 mb-3">Role Statistics</h3><div class="d-flex justify-content-between"><span class="hint">Permissions</span>{{ count($labels) }}</div><div class="d-flex justify-content-between"><span class="hint">Staff members</span>{{ $staff->count() }}</div></div>
        <div class="card-w small"><h3 class="h5 mb-3">System Information</h3><div class="d-flex justify-content-between"><span class="hint">Created</span>{{ $role->created_at->format('M d, Y') }}</div><div class="d-flex justify-content-between"><span class="hint">Last Updated</span>{{ $role->updated_at->format('M d, Y') }}</div></div>
    </div>
</div>
@endsection
