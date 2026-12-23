@extends('layouts.admin')
@section('title', 'Edit Teacher')
@section('content')
<div class="card-w">
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-4">
        <h2 class="mb-0">Tutor ID: {{ $teacher->id }}</h2>
        @if($subscription)<em class="fw-semibold text-success">{{ $subscription->label() }} — Remaining Leads: {{ $subscription->leadsRemaining() }} / {{ $subscription->leads_total }}@if($subscription->end_date) — till {{ $subscription->end_date->format('d M Y') }}@endif</em>
        @else<em class="fw-semibold" style="color:#6b7280">No active subscription — Remaining Leads: 0 / 0</em>@endif
    </div>
    <form method="post" action="{{ route('admin.teachers.update', $teacher) }}">@csrf @method('PUT')
        <fieldset @cannot('teachers.edit') disabled @endcannot>@include('admin.partials.teacher-fields')</fieldset>
        <div class="d-flex justify-content-end gap-2 mt-4"><a href="{{ route('admin.teachers') }}" class="b gray3">Back</a>@can('teachers.edit')<button class="b blue">Save</button>@endcan</div>
    </form>
    <div class="d-flex flex-wrap gap-3 mt-3">
        @can('teachers.edit')<a class="b cyan" href="{{ route('admin.teachers.subjects', $teacher) }}">Update Class &amp; Subjects</a>@endcan
        @can('transactions.list')<a class="b green5" href="{{ route('admin.teachers.transactions', $teacher) }}">Add Payment</a>@endcan
        @can('my_clients.create')<button type="button" class="b yellow" data-bs-toggle="modal" data-bs-target="#follow-up" data-name="{{ $teacher->fullName() }}" data-email="{{ $teacher->email }}" data-url="{{ route('admin.followups.store', $teacher) }}">Add Follow Up</button>@endcan
        <a class="b gray5" href="{{ route('admin.teachers.enquiries', $teacher) }}">View Enquiries</a>
        @can('teachers.edit')<a class="b red" href="{{ route('admin.teachers.password', $teacher) }}">Change Password</a>@endcan
        @can('my_clients.create')
            <button type="button" class="b purple" data-bs-toggle="modal" data-bs-target="#send-plan" data-name="{{ $teacher->fullName() }}" data-email="{{ $teacher->email }}" data-url="{{ route('admin.teachers.send-plan', $teacher) }}">Send Plan</button>
            <button type="button" class="b cyan" data-bs-toggle="modal" data-bs-target="#send-enquiry">Send Manual Enquiry Email</button>
        @endcan
    </div>
    <div class="card-w mt-4 p-3">
        <div class="d-flex justify-content-between align-items-center mb-3"><h3 class="h5 mb-0">Follow Ups</h3><a class="small" href="{{ route('admin.followups', $teacher) }}">Manage / Edit</a></div>
        <div class="scroll-x"><table class="lt">
            <thead><tr><th>Plan</th><th>Amount</th><th>Status</th><th>Employee</th><th>Remarks</th><th>Created</th><th>Last Updated</th></tr></thead>
            <tbody>
            @forelse($teacher->followUps()->with(['staff', 'plan'])->latest('id')->limit(10)->get() as $f)
                <tr><td>{{ $f->plan?->name ?? '—' }}</td><td>{{ $f->amount ? '₹'.number_format($f->amount, 2) : '—' }}</td><td>@include('admin.partials.status', ['status' => $f->status])</td><td>{{ $f->staff?->name ?? '—' }}</td><td style="overflow-wrap:anywhere">{{ $f->remarks ?: '—' }}</td><td class="text-nowrap">{{ $f->created_at->format('M d, Y H:i') }}</td><td class="text-nowrap">{{ $f->updated_at->format('M d, Y H:i') }}</td></tr>
            @empty<tr><td colspan="7" class="text-center text-secondary py-4 fs-6">No follow ups yet.</td></tr>@endforelse
            </tbody>
        </table></div>
    </div>
</div>
@can('admin')
<div class="card-w mt-4">
    <h2 class="mb-3">Uploaded Documents</h2>
    @forelse($teacher->documents as $doc)
        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
            <div><strong>{{ \App\Models\TeacherDocument::TYPES[$doc->type] ?? $doc->type }}</strong>@if($doc->label)<small class="text-muted"> — {{ $doc->label }}</small>@endif<div class="small text-muted" style="overflow-wrap:anywhere">{{ $doc->original_name }}</div></div>
            <a href="{{ route('admin.documents.download', $doc) }}" class="b sm blue6">Download</a>
        </div>
    @empty<p class="text-muted mb-0">No documents uploaded.</p>@endforelse
</div>
@endcan
@include('admin.partials.client-modals', ['withPlan' => true])
@include('admin.partials.enquiry-modal')
@endsection
