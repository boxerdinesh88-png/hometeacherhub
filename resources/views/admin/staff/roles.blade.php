@extends('layouts.admin')
@section('title', 'Role Management')
@section('header', 'Welcome')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div><h2 class="h-page">Role Management</h2><p class="text-secondary mt-2 mb-0">Create and manage user roles and their permissions</p></div>
    @can('staff.create')<a class="b green px-4 py-2 rounded-2" href="{{ route('admin.roles.create') }}">@include('admin.partials.icon', ['i' => 'plus'])Create New Role</a>@endcan
</div>
<div class="row g-4 mb-4">
    @foreach([['Total Roles', $counts['total'], 'users', 'green'], ['Active Roles', $counts['active'], 'check-circle', 'blue'], ['Inactive Roles', $counts['inactive'], 'ban', 'gray'], ['Permissions Assigned', $counts['permissions'], 'shield', 'purple']] as [$label, $n, $icon, $color])
        <div class="col-sm-6 col-xl"><div class="card-w stat h-100"><span class="ic {{ $color }}">@include('admin.partials.icon', ['i' => $icon, 'size' => 32])</span><div><small>{{ $label }}</small><strong>{{ $n }}</strong></div></div></div>
    @endforeach
</div>
<form method="get" class="card-w soft mb-4"><div class="row g-3">
    <div class="col-md-6"><label class="form-label s" for="q">Search</label><input name="q" id="q" value="{{ request('q') }}" class="form-control" placeholder="Search by role name..."></div>
    <div class="col-md-6"><label class="form-label s" for="active">Status</label><select name="active" id="active" class="form-select"><option value="">All Roles</option><option value="1" @selected(request('active') === '1')>Active</option><option value="0" @selected(request('active') === '0')>Inactive</option></select></div>
</div><div class="d-flex gap-2 mt-3"><button class="b green rounded-2">@include('admin.partials.icon', ['i' => 'search', 'size' => 16])Search</button><a class="b gray5 rounded-2" href="{{ route('admin.roles') }}">Clear</a></div></form>
<p class="text-secondary">Showing {{ $roles->firstItem() ?? 0 }} to {{ $roles->lastItem() ?? 0 }} of {{ $roles->total() }} roles</p>
<div class="card-w p-0 scroll-x"><table class="lt">
    <thead><tr>@foreach(['Actions', 'Role Name', 'Description', 'Permissions', 'Status', 'Staff Count'] as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
    <tbody>
    @forelse($roles as $r)
        @php($labels = $r->permissionLabels())
        <tr>
            <td class="text-nowrap fw-medium">@can('staff.view')<a class="act" href="{{ route('admin.roles.show', $r) }}">View</a>@endcan @can('staff.edit')<a class="act g" href="{{ route('admin.roles.edit', $r) }}">Edit</a>@endcan
                @can('staff.delete')<form method="post" action="{{ route('admin.roles.destroy', $r) }}" class="d-inline" data-confirm="Delete the role {{ $r->name }}? {{ $r->users_count }} staff members will lose its permissions.">@csrf @method('DELETE')<button class="act r fw-medium">Delete</button></form>@endcan</td>
            <td><div class="d-flex align-items-center gap-3"><span class="avatar md green">{{ mb_strtoupper(mb_substr($r->name, 0, 1)) }}</span><div><strong class="fw-semibold">{{ $r->name }}</strong><div class="hint">Created: {{ $r->created_at->format('M d, Y') }}</div></div></div></td>
            <td>{{ $r->description ? \Illuminate\Support\Str::limit($r->description, 60) : 'No description' }}</td>
            <td>@forelse(array_slice($labels, 0, 3) as $p)<span class="pill green">{{ $p }}</span> @empty<span class="text-secondary">No permissions</span>@endforelse @if(count($labels) > 3)<span class="pill">+{{ count($labels) - 3 }} more</span>@endif</td>
            <td>@include('admin.partials.status', ['status' => $r->is_active ? 'Active' : 'Inactive'])</td><td>{{ $r->users_count }} staff members</td>
        </tr>
    @empty<tr><td colspan="6" class="text-center text-secondary">No roles found.</td></tr>@endforelse
    </tbody>
</table></div>
{{ $roles->links('admin.partials.pagination') }}
@endsection
