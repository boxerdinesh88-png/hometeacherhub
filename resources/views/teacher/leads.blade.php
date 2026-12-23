@extends('layouts.teacher')
@section('title', 'Enquiries')
@section('heading', 'Leads')
@section('subtitle', 'Explore the latest tutoring leads.')
@section('content')
@if($remaining)
    <p class="text-secondary small text-center">Each new contact uses 1 enquiry from your plan. Remaining: <strong>{{ $remaining }}</strong></p>
@else
    <div class="alert alert-warning text-center">You have no enquiries left to open. <a href="{{ route('teacher.plans') }}">Choose a plan</a> to view contacts.</div>
@endif
@forelse($leads as $lead)
    <article class="panel mb-3">
        <div class="d-flex justify-content-between gap-3 mb-2">
            <h2 class="h6 fw-bold mb-0">Tutor Needed For {{ $lead->subjects }} ({{ $lead->grade }})</h2>
            <small class="text-secondary text-nowrap">Enquiry ID: #{{ $lead->id }}</small>
        </div>
        <div class="row gy-1 small">
            <div class="col-md-6"><strong>Name:</strong> {{ $lead->student_name }}</div>
            <div class="col-md-6"><strong>Teaching Mode:</strong> {{ $lead->teaching_mode }}</div>
            <div class="col-md-6"><strong>Approx Fees:</strong> {{ ctype_digit(substr((string) $lead->budget, 0, 1)) ? '₹' : '' }}{{ $lead->budget ?: '—' }}</div>
            <div class="col-md-6"><strong>Address:</strong> {{ $lead->location ?: '—' }}</div>
            <div class="col-md-6"><strong>Sessions/Month:</strong> {{ $lead->sessions_per_month ? $lead->sessions_per_month.' sessions/month' : '—' }}</div>
            <div class="col-md-6"><strong>Required Teacher's Gender:</strong> {{ $lead->gender_required }}</div>
            @if($lead->requirements)
                <div class="col-12 mt-2"><strong>Message:</strong><div style="white-space: pre-line">{{ $lead->requirements }}</div></div>
            @endif
        </div>
        <div class="d-flex justify-content-between align-items-center gap-3 border-top mt-3 pt-3 small">
            <div>
                <div><i class="bi bi-eye me-1"></i><strong>Views:</strong> {{ $lead->views_count }}
                    <i class="bi bi-info-circle ms-1 text-secondary" tabindex="0" data-bs-toggle="tooltip" title="Number of teachers who opened this contact. It closes after {{ \App\Models\Enquiry::MAX_VIEWS }}."></i></div>
                <div><i class="bi bi-calendar me-1"></i><strong>Posted:</strong> {{ $lead->created_at->diffForHumans() }}</div>
            </div>
            @if(in_array($lead->id, $unlockedIds))
                <a class="btn btn-success btn-sm" href="tel:{{ $lead->phone }}"><i class="bi bi-telephone me-1"></i>{{ $lead->phone }}</a>
            @else
                <form method="post" action="{{ route('teacher.unlock', $lead) }}">@csrf<button class="btn btn-dark btn-sm px-3">View Contact</button></form>
            @endif
        </div>
    </article>
@empty
    <div class="panel text-center text-secondary">No open enquiries right now.</div>
@endforelse
{{ $leads->links() }}
@endsection
