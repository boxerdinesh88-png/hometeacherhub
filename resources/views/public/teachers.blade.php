@extends('layouts.app')
@section('title', 'Search Teachers')
@section('content')
@php $C = \App\Http\Controllers\PublicController::class; @endphp
<form method="get" action="{{ route('teachers.search') }}" id="teacher-search">
    <div class="card card-hth p-4 mb-4">
        <div class="lp-kicker">Tutor marketplace</div>
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
            <div>
                <h2 class="fw-bold mb-1" style="color:#0b2e27">Search Teachers</h2>
                <p class="text-muted mb-2">Find qualified tutors in your area. Filter by location, class and subject.</p>
                <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="bi bi-award me-1"></i>Showing {{ $teachers->total() }} tutors</span>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <div class="input-group" style="width:280px">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input name="q" value="{{ $filters['q'] ?? '' }}" class="form-control" placeholder="Search by name, subject or location">
                </div>
                <select name="sort" class="form-select" style="width:190px" onchange="this.form.submit()">
                    <option value="">Name (A–Z)</option>
                    <option value="experience" @selected(($filters['sort'] ?? '') === 'experience')>Most experienced</option>
                    <option value="fees_low" @selected(($filters['sort'] ?? '') === 'fees_low')>Fees: low to high</option>
                    <option value="fees_high" @selected(($filters['sort'] ?? '') === 'fees_high')>Fees: high to low</option>
                </select>
                <button class="btn btn-hth">Search</button>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <aside class="col-lg-3">
            <button type="button" class="btn btn-outline-success w-100 d-lg-none mb-2" data-bs-toggle="collapse" data-bs-target="#filters" aria-controls="filters" aria-expanded="false"><i class="bi bi-funnel me-1"></i>Filters</button>
            <div class="collapse d-lg-block" id="filters">
                <div class="card card-hth p-3 mb-3"><div class="lp-kicker">Filters</div><strong>Refine tutor search</strong><a href="{{ route('teachers.search') }}" class="small text-success">Clear all filters</a></div>
                @include('partials.radio-filter', ['name' => 'location', 'title' => 'Location', 'icon' => 'bi-geo-alt', 'options' => array_combine($locations->all(), $locations->all())])
                @include('partials.radio-filter', ['name' => 'class', 'title' => 'Class', 'icon' => 'bi-mortarboard', 'options' => array_combine($classes, $classes)])
                @include('partials.radio-filter', ['name' => 'subject', 'title' => 'Subject', 'icon' => 'bi-book', 'options' => array_combine($subjects, $subjects)])
                @include('partials.radio-filter', ['name' => 'experience', 'title' => 'Experience', 'icon' => 'bi-briefcase', 'options' => array_combine($C::EXPERIENCE, array_map(fn ($v) => "$v years", $C::EXPERIENCE))])
                @include('partials.radio-filter', ['name' => 'fees', 'title' => 'Price Range', 'icon' => 'bi-cash', 'options' => array_combine($C::FEES, array_map(fn ($v) => "₹$v/hour", $C::FEES))])
            </div>
        </aside>

        <div class="col-lg-9">
            <div class="row g-4">
                @forelse($teachers as $t)
                    <div class="col-md-6">
                        <div class="card card-hth h-100 p-4">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <h5 class="fw-bold mb-0">{{ $t->fullName() }}</h5>
                                    <small class="text-success">{{ $t->qualifications ?: 'Qualification not listed' }}</small>
                                </div>
                                <div class="info-row text-center">
                                    <small class="lp-kicker">Price</small>
                                    <div class="fw-bold">{{ $t->expected_fees > 0 ? '₹'.number_format($t->expected_fees) : 'On request' }}</div>
                                    @if($t->expected_fees > 0)<small class="text-muted">/hour</small>@endif
                                </div>
                            </div>
                            <div class="d-flex gap-2 flex-wrap my-3">
                                <span class="badge bg-warning-subtle text-dark border"><i class="bi bi-briefcase me-1"></i>{{ $t->experience }} years experience</span>
                                <span class="badge bg-light text-dark border"><i class="bi bi-laptop me-1"></i>{{ $t->teaching_mode }}</span>
                            </div>
                            <div class="info-row mb-2"><i class="bi bi-geo-alt text-success me-2"></i>{{ $t->location ?: 'Location not listed' }}</div>
                            <div class="info-row mb-3"><i class="bi bi-mortarboard text-success me-2"></i>{{ $t->classes ?: 'Classes not listed' }}</div>
                            <div class="small fw-bold text-uppercase text-muted mb-1">Subjects</div>
                            <div class="mb-3">
                                @foreach(array_filter(array_map('trim', explode(',', (string) $t->subjects))) as $tag)
                                    <span class="tag">{{ $tag }}</span>
                                @endforeach
                            </div>
                            <div class="d-flex gap-2 mt-auto">
                                <a href="{{ route('teachers.show', $t) }}" class="btn btn-outline-success flex-fill">View Profile</a>
                                <a href="{{ route('contact', ['teacher' => $t->id]) }}" class="btn btn-hth flex-fill">Contact Tutor</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="card card-hth p-5 text-center">
                            <i class="bi bi-search fs-1 text-success"></i>
                            <h5 class="mt-3">No teachers match these filters</h5>
                            <p class="text-muted mb-0">Try another subject, class or location, or <a href="{{ route('teachers.search') }}">clear all filters</a>.</p>
                        </div>
                    </div>
                @endforelse
            </div>
            <div class="mt-4 d-flex justify-content-center">{{ $teachers->links() }}</div>
        </div>
    </div>
</form>
@endsection
