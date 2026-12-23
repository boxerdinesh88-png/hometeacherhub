@extends('layouts.admin')
@section('title', $user->name)
@section('header', 'Welcome')
@section('content')
@php($canDelete = $user->role === 'staff' && ! $user->trashed() && auth()->user()->can('staff.delete'))
@php($canEdit = ! $user->trashed() && auth()->user()->can('staff.edit'))
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div class="d-flex align-items-center gap-3"><a href="{{ route('admin.staff') }}" aria-label="Back">@include('admin.partials.icon', ['i' => 'back', 'size' => 24])</a><div><h2 class="h-page">{{ $user->name }}</h2><div class="hint">Staff Member Details</div></div></div>
    <div class="d-flex gap-2">
        @if($user->trashed())@can('staff.delete')<form method="post" action="{{ route('admin.staff.restore', $user) }}">@csrf<button class="b green rounded-2">Restore</button></form>@endcan @endif
        @if($canEdit)<a class="b green rounded-2" href="{{ route('admin.staff.edit', $user) }}">@include('admin.partials.icon', ['i' => 'edit', 'size' => 16])Edit</a>@endif
        @if($canDelete)<form method="post" action="{{ route('admin.staff.destroy', $user) }}" data-confirm="Delete {{ $user->name }}? They will not be able to log in.">@csrf @method('DELETE')<button class="b red6 rounded-2">@include('admin.partials.icon', ['i' => 'trash', 'size' => 16])Delete</button></form>@endif
    </div>
</div>
<div class="row g-4">
    <div class="col-lg-8 d-grid gap-4 align-content-start">
        @foreach(['Personal Information' => ['Full Name' => $user->name, 'Email' => $user->email, 'Phone Number' => $user->phone, 'Username' => $user->username], 'Employment Details' => ['Department' => $user->department, 'Position' => $user->position, 'Hire Date' => $user->hire_date?->format('F d, Y'), 'Salary' => $user->salary !== null ? '₹'.number_format($user->salary, 2) : null]] as $title => $rows)
            <div class="card-w"><h2 class="mb-4">{{ $title }}</h2><div class="row g-4">@foreach($rows as $label => $value)<div class="col-sm-6"><div class="hint fw-medium">{{ $label }}</div><div style="overflow-wrap:anywhere">{{ $value ?: '—' }}</div></div>@endforeach</div></div>
        @endforeach
        <div class="card-w"><h2 class="mb-4">Roles &amp; Permissions</h2>
            @if($user->isAdmin())<p class="mb-0">Full admin: can open and change everything.</p>@endif
            @forelse($user->roles as $r)
                <div class="border rounded-3 p-3 mb-2"><div class="d-flex justify-content-between"><h3 class="h5">{{ $r->name }}</h3>@include('admin.partials.status', ['status' => $r->is_active ? 'Active' : 'Inactive'])</div><div class="small fw-medium mb-2">Permissions:</div>@forelse($r->permissionLabels() as $p)<span class="pill green mb-1">{{ $p }}</span> @empty<span class="hint">No permissions</span>@endforelse</div>
            @empty @unless($user->isAdmin())<p class="hint mb-0">No roles yet. This person can only see the dashboard.</p>@endunless @endforelse
        </div>
        @if($user->notes)<div class="card-w"><h2 class="mb-3">Notes</h2><div style="white-space:pre-line;overflow-wrap:anywhere">{{ $user->notes }}</div></div>@endif
    </div>
    <div class="col-lg-4 d-grid gap-4 align-content-start">
        <div class="card-w text-center"><span class="avatar lg">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span><h3 class="h5 mt-3 mb-1">{{ $user->name }}</h3><div class="text-secondary">{{ $user->position }}</div><div class="hint">{{ $user->department }}</div><div class="mt-2">@include('admin.partials.status', ['status' => $user->trashed() ? 'Deleted' : $user->status])</div></div>
        @if($canEdit)
            <div class="card-w"><h3 class="h5 mb-3">Quick Actions</h3><div class="d-grid gap-2"><a class="b blue6 rounded-2" href="{{ route('admin.staff.edit', $user) }}">Edit Staff Member</a><a class="b red rounded-2" href="{{ route('admin.staff.password', $user) }}">Change Password</a></div></div>
            @if($user->role === 'staff')<form method="post" action="{{ route('admin.staff.status', $user) }}" class="card-w soft">@csrf @method('PUT')<h3 class="h5 mb-3">Status Management</h3><label class="form-label s" for="status">Change Status</label><select name="status" id="status" class="form-select mb-3">@foreach(['Active', 'Inactive', 'Suspended'] as $s)<option @selected($user->status === $s)>{{ $s }}</option>@endforeach</select><button class="b green rounded-2 w-100">Update Status</button></form>@endif
        @endif
        <div class="card-w small"><h3 class="h5 mb-3">System Information</h3><div class="d-flex justify-content-between"><span class="hint">Created</span>{{ $user->created_at->format('M d, Y') }}</div><div class="d-flex justify-content-between"><span class="hint">Last Updated</span>{{ $user->updated_at->format('M d, Y') }}</div><div class="d-flex justify-content-between"><span class="hint">Last Login</span>{{ $user->last_login_at?->format('M d, Y H:i') ?? 'Never' }}</div></div>
    </div>
</div>
@endsection
