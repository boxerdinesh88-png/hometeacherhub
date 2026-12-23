@extends('layouts.app')
@section('title', 'Search Students · Home Teachers Hub')
@section('content')
@php
    $C = \App\Http\Controllers\PublicController::class;
    $rupees = fn ($list, $unit) => array_combine($list, array_map(fn ($v) => '₹'.str_replace('-', '–', $v)."/$unit", $list));
@endphp
<form method="get" action="{{ route('students') }}">
    <div class="card card-hth p-4 mb-4">
        <div class="lp-kicker">Marketplace</div>
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
            <div>
                <h1 class="lp-title h2 mb-1">Search Students</h1>
                <p class="text-muted mb-2">Find open tuition enquiries by location, class, subject and budget.</p>
                <span class="tag"><i class="bi bi-people me-1"></i>Showing {{ $enquiries->total() }} {{ Str::plural('lead', $enquiries->total()) }}</span>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <input type="search" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" style="width:270px" placeholder="Search by subject, class or location" aria-label="Search students">
                <select name="sort" class="form-select" style="width:170px" aria-label="Sort by" onchange="this.form.submit()">
                    @foreach(['' => 'Newest Leads', 'budget' => 'Highest Budget', 'applied' => 'Most Applied'] as $v => $l)<option value="{{ $v }}" @selected(($filters['sort'] ?? '') === $v)>{{ $l }}</option>@endforeach
                </select>
                <button class="btn btn-hth">Search</button>
            </div>
        </div>
    </div>
    <div class="row g-4">
        <aside class="col-lg-3">
            <button type="button" class="btn btn-outline-success w-100 d-lg-none mb-2" data-bs-toggle="collapse" data-bs-target="#filters" aria-controls="filters" aria-expanded="false"><i class="bi bi-funnel me-1"></i>Filters</button>
            <div class="collapse d-lg-block" id="filters">
                <div class="card card-hth p-3 mb-3"><div class="lp-kicker">Filters</div><strong>Refine student search</strong><a href="{{ route('students') }}" class="small text-success">Clear all filters</a></div>
                @include('partials.radio-filter', ['name' => 'location', 'title' => 'Location', 'icon' => 'bi-geo-alt', 'options' => array_combine($locations, $locations)])
                @include('partials.radio-filter', ['name' => 'class', 'title' => 'Class', 'icon' => 'bi-mortarboard', 'options' => array_combine($C::CLASSES, $C::CLASSES)])
                @include('partials.radio-filter', ['name' => 'subject', 'title' => 'Subject', 'icon' => 'bi-book', 'options' => array_combine($C::SUBJECTS, $C::SUBJECTS)])
                @include('partials.radio-filter', ['name' => 'budget', 'title' => 'Budget Range', 'icon' => 'bi-cash', 'options' => $rupees($C::BUDGETS, 'month')])
                @include('partials.radio-filter', ['name' => 'mode', 'title' => 'Mode', 'icon' => 'bi-laptop', 'options' => ['Online' => 'Online', 'Offline' => 'Offline', 'Teacher Place' => 'Teacher Place', 'Institute' => 'Institute']])
                @include('partials.radio-filter', ['name' => 'gender', 'title' => 'Preferred Tutor', 'icon' => 'bi-person', 'options' => ['Male' => 'Male', 'Female' => 'Female']])
            </div>
        </aside>
        <div class="col-lg-9">
            <div class="row g-4">
                @forelse($enquiries as $e)
                    <div class="col-md-6">@include('partials.enquiry-card')</div>
                @empty
                    <div class="col-12"><div class="card card-hth p-5 text-center">
                        <h2 class="h5">No enquiries match these filters</h2>
                        <p class="text-muted mb-0">Try another subject, class or location, or <a href="{{ route('students') }}">clear all filters</a>.</p>
                    </div></div>
                @endforelse
            </div>
            <div class="mt-4 d-flex justify-content-center">{{ $enquiries->links() }}</div>
        </div>
    </div>
</form>
@endsection
