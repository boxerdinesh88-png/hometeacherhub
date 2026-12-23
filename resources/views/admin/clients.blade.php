@extends('layouts.admin')
@section('title', ['mine' => 'My Clients', 'previous' => 'Previous Clients', 'active' => 'Active Clients'][$page])
@section('content')
<p class="small text-secondary mb-3">
    @if($page === 'mine')Clients assigned to: <strong class="text-primary">{{ auth()->user()->name }}</strong>
    @elseif($page === 'previous')Common pool: Clients with no follow-up in last {{ \App\Models\FollowUp::POOL_DAYS }} days (status: case, not interested, interested). Any staff can view and add follow-ups.
    @else Clients with payment received (status: Received Amount) - Assigned to: <strong class="text-primary">{{ auth()->user()->name }}</strong>@endif
</p>
@include('admin.partials.search')
@if($teachers->isEmpty())
    <div class="card-w line text-center mt-4 py-4">
        <span class="text-secondary">@include('admin.partials.icon', ['i' => 'users', 'size' => 48])</span>
        <div class="small fw-semibold mt-1">No {{ ['mine' => 'clients', 'previous' => 'previous clients', 'active' => 'active clients'][$page] }} found</div>
        <div class="hint">{{ ['mine' => 'Add a follow-up to a teacher and they will appear here.', 'previous' => 'Clients appear here when nobody has updated them for a week.', 'active' => "You don't have any active clients yet. Clients will appear here once they have made payment (status: Received Amount)."][$page] }}</div>
    </div>
@else
<div class="scroll-x mt-4"><table class="gt">
    <thead><tr><th>Actions</th><th>Teacher ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Location</th><th>Latest Status</th><th>{{ $page === 'previous' ? 'Days Since Update' : 'Follow-ups' }}</th></tr></thead>
    <tbody>
    @foreach($teachers as $t)
        <tr>
            <td style="min-width:225px">@can('teachers.view')<a class="act" href="{{ route('admin.teachers.edit', $t) }}">View</a>@endcan @include('admin.partials.client-actions')</td>
            <td>#{{ $t->id }}</td><td>{{ $t->fullName() }}</td><td>{{ $t->email }}</td><td>{{ $t->phone }}</td><td>{{ $t->permanent_address ?: $t->location ?: 'Not specified' }}</td>
            <td>@include('admin.partials.status', ['status' => $t->latestFollowUp->status])</td>
            <td>@if($page === 'previous')<span class="pill orange fs-6 fw-normal">{{ (int) $t->latestFollowUp->updated_at->diffInDays() }} days</span>@else<span class="pill fs-6 fw-normal" style="background:#e5e7eb">{{ $t->follow_ups_count }}</span>@endif</td>
        </tr>
    @endforeach
    </tbody>
</table></div>
{{ $teachers->links('admin.partials.pagination') }}
@endif
@include('admin.partials.client-modals')
@endsection
