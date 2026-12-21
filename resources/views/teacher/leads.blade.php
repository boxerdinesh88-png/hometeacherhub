@extends('layouts.teacher')
@section('title', 'Enquiries')
@section('content')
<p class="text-muted small">Student contact details are shown only after you click View Contact. Each unlock uses 1 credit.
    Remaining credits: <strong>{{ $sub ? $sub->leadsRemaining() : 0 }}</strong></p>
<div class="row g-3">
@forelse($leads as $lead)
    <div class="col-md-6"><div class="panel h-100">
        <div class="d-flex justify-content-between">
            <h6>Tutor needed: {{ $lead->subjects }} (Class {{ $lead->grade }})</h6>
            <small class="text-muted">#{{ $lead->id }}</small>
        </div>
        <ul class="list-unstyled small mb-3">
            <li><strong>Teaching Mode:</strong> {{ $lead->teaching_mode }}</li>
            <li><strong>Approx Fees:</strong> {{ $lead->budget ?: '—' }}</li>
            <li><strong>Sessions/Month:</strong> {{ $lead->sessions_per_month }}</li>
            <li><strong>Address:</strong> {{ $lead->location ?: '—' }}</li>
            <li><strong>Required Teacher's Gender:</strong> {{ $lead->gender_required }}</li>
            <li><strong>Views:</strong> {{ $lead->views_count }}/{{ \App\Models\Enquiry::MAX_VIEWS }}</li>
        </ul>
        @if(in_array($lead->id, $unlockedIds))
            <div class="alert alert-success py-2 mb-0">Unlocked: {{ $lead->student_name }} — {{ $lead->phone }}</div>
        @else
            <form method="post" action="{{ route('teacher.unlock', $lead) }}">
                @csrf
                <button class="btn btn-primary btn-sm">View Contact (1 credit)</button>
            </form>
        @endif
    </div></div>
@empty
    <div class="col-12 text-muted">No open enquiries right now.</div>
@endforelse
</div>
<div class="mt-3">{{ $leads->links() }}</div>
@endsection
