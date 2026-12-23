@extends('layouts.admin')
@section('title', 'Staff Management')
@section('header', 'Welcome')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div><h2 class="h-page">Staff Management</h2><p class="text-secondary mt-2 mb-0">Manage your staff members and their roles</p></div>
    @can('staff.create')<a class="b blue6 px-4 py-2 rounded-2" href="{{ route('admin.staff.create') }}">@include('admin.partials.icon', ['i' => 'plus'])Add New Staff</a>@endcan
</div>
<div class="row g-4 mb-4">
    @foreach([['Total Staff', $counts['total'], 'users-one', 'blue'], ['Active Staff', $counts['active'], 'check-circle', 'green'], ['Inactive Staff', $counts['inactive'], 'ban', 'gray'], ['Suspended Staff', $counts['suspended'], 'warning', 'red'], ['Departments', $counts['departments'], 'building', 'purple']] as [$label, $n, $icon, $color])
        <div class="col-sm-6 col-xl"><div class="card-w stat h-100"><span class="ic {{ $color }}">@include('admin.partials.icon', ['i' => $icon, 'size' => 32])</span><div><small>{{ $label }}</small><strong>{{ $n }}</strong></div></div></div>
    @endforeach
</div>
<form method="get" class="card-w soft mb-4">
    <div class="row g-3">
        <div class="col-md-4"><label class="form-label s" for="q">Search</label><input name="q" id="q" value="{{ request('q') }}" class="form-control" placeholder="Search by name, email, or department..."></div>
        <div class="col-md-4"><label class="form-label s" for="status">Status</label><select name="status" id="status" class="form-select"><option value="">All Statuses</option>@foreach(['Active', 'Inactive', 'Suspended'] as $s)<option @selected(request('status') === $s)>{{ $s }}</option>@endforeach</select></div>
        <div class="col-md-4"><label class="form-label s" for="department">Department</label><input name="department" id="department" value="{{ request('department') }}" class="form-control" placeholder="Filter by department..."></div>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2 mt-3"><label class="form-check mb-0 me-2 small"><input type="checkbox" class="form-check-input" name="deleted" value="1" @checked(request('deleted'))> Include deleted staff</label>
        <button class="b blue6 rounded-2">@include('admin.partials.icon', ['i' => 'search', 'size' => 16])Search</button><a class="b gray5 rounded-2" href="{{ route('admin.staff') }}">Clear</a></div>
</form>
<p class="text-secondary">Showing {{ $staff->firstItem() ?? 0 }} to {{ $staff->lastItem() ?? 0 }} of {{ $staff->total() }} staff members</p>
<div class="card-w p-0 scroll-x"><table class="lt">
    <thead><tr>@foreach(['Actions', 'Name', 'Email', 'Department', 'Position', 'Status', 'Roles'] as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
    <tbody>
    @forelse($staff as $u)
        <tr>
            <td class="text-nowrap fw-medium">
                @can('staff.view')<a class="act" href="{{ route('admin.staff.show', $u) }}">View</a>@endcan
                @unless($u->trashed())
                    @can('staff.edit')<a class="act g" href="{{ route('admin.staff.edit', $u) }}">Edit</a>@endcan
                    @if($u->role === 'staff')@can('staff.delete')<form method="post" action="{{ route('admin.staff.destroy', $u) }}" class="d-inline" data-confirm="Delete {{ $u->name }}? They will not be able to log in.">@csrf @method('DELETE')<button class="act r fw-medium">Delete</button></form>@endcan @endif
                @endunless
            </td>
            <td><div class="d-flex align-items-center gap-3"><span class="avatar md">{{ mb_strtoupper(mb_substr($u->name, 0, 1)) }}</span><div><strong class="fw-semibold">{{ $u->name }}</strong><div class="hint">{{ $u->phone }}</div></div></div></td>
            <td>{{ $u->email }}</td><td>{{ $u->department ?: '—' }}</td><td>{{ $u->position ?: '—' }}</td>
            <td>@include('admin.partials.status', ['status' => $u->trashed() ? 'Deleted' : $u->status])</td>
            <td>@if($u->isAdmin())<span class="pill purple">Full admin</span>@endif @foreach($u->roles as $r)<span class="pill blue">{{ $r->name }}</span> @endforeach</td>
        </tr>
    @empty<tr><td colspan="7" class="text-center text-secondary">No staff members found.</td></tr>@endforelse
    </tbody>
</table></div>
{{ $staff->links('admin.partials.pagination') }}
@endsection
