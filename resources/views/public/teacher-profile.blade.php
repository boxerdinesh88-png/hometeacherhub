@extends('layouts.app')
@section('title', $t->fullName().' · Home Teachers Hub')
@section('content')
{{-- Public: never print the phone, email, address or documents here. --}}
<a href="{{ route('teachers.search') }}" class="text-success"><i class="bi bi-arrow-left me-1"></i>All teachers</a>
<div class="card card-hth p-4 p-lg-5 mt-3">
    <div class="d-flex flex-wrap justify-content-between gap-3">
        <div>
            <h1 class="lp-title h2 mb-1">{{ $t->fullName() }}</h1>
            <p class="text-success mb-2">{{ $t->qualifications ?: 'Qualification not listed' }}</p>
            <span class="tag"><i class="bi bi-briefcase me-1"></i>{{ $t->experience }} {{ Str::plural('year', $t->experience) }} experience</span>
            <span class="tag"><i class="bi bi-laptop me-1"></i>{{ $t->teaching_mode }}</span>
            <span class="tag"><i class="bi bi-geo-alt me-1"></i>{{ $t->location ?: 'Location not listed' }}</span>
        </div>
        <div class="text-md-end">
            <div class="lp-kicker">Fees</div>
            <div class="h4 fw-bold">{{ $t->expected_fees > 0 ? '₹'.number_format($t->expected_fees).'/hour' : 'On request' }}</div>
            <a href="{{ route('contact', ['teacher' => $t->id]) }}" class="btn btn-hth">Contact Tutor <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
    </div>
    <hr>
    <h2 class="h5 lp-title">Classes and subjects</h2>
    @forelse($t->pickedSubjects() as $class => $list)
        <div class="mb-3"><strong>{{ preg_match('/^[IVX]+$/', $class) ? "Class $class" : $class }}</strong><div>@foreach($list as $s)<span class="tag">{{ $s }}</span>@endforeach</div></div>
    @empty
        <p class="mb-1"><strong>Classes:</strong> {{ $t->classes ?: 'Not listed' }}</p>
        <p class="mb-0"><strong>Subjects:</strong> {{ $t->subjects ?: 'Not listed' }}</p>
    @endforelse
</div>
@endsection
