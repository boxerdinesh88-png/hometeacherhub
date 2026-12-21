@extends('layouts.teacher')
@section('title', 'Dashboard')
@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="panel"><small class="text-muted">Open Enquiries</small><h3>{{ $openLeads }}</h3></div></div>
    <div class="col-md-3"><div class="panel"><small class="text-muted">Contacts Unlocked</small><h3>{{ $unlocked }}</h3></div></div>
    <div class="col-md-3"><div class="panel"><small class="text-muted">Remaining Credits</small><h3>{{ $sub ? $sub->leadsRemaining() : 0 }}</h3></div></div>
    <div class="col-md-3"><div class="panel"><small class="text-muted">Current Plan</small>
        <h5 class="mb-0">{{ $sub ? $sub->label() : 'No active plan' }}</h5>
        @unless($sub)<a href="{{ route('teacher.plans') }}" class="small">Choose a plan</a>@endunless
    </div></div>
</div>
<div class="panel">
    <h5>Applied Enquiries</h5>
    <p class="text-muted small">Details of the last 5 enquiries you have unlocked.</p>
    <table class="table mb-0">
        <thead><tr><th>Student Name</th><th>Phone Number</th><th>Viewed Date</th></tr></thead>
        <tbody>
        @forelse($recent as $v)
            <tr><td>{{ $v->enquiry->student_name }}</td><td>{{ $v->enquiry->phone }}</td><td>{{ $v->created_at->format('d M Y') }}</td></tr>
        @empty
            <tr><td colspan="3" class="text-muted">No enquiries yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
