@extends('layouts.app')
@section('title', 'Search Teachers')
@section('content')
<style>
    .lp-kicker { font-size: .78rem; letter-spacing: .12em; text-transform: uppercase; color: #1a8a74; font-weight: 700; }
    .filter-card { background: #fff; border-radius: 14px; box-shadow: 0 6px 20px rgba(7,59,51,.08); padding: 16px; margin-bottom: 14px; }
    .filter-card h6 { font-weight: 700; margin-bottom: 10px; }
    .filter-list { max-height: 220px; overflow-y: auto; font-size: .9rem; }
    .teacher-card { border: 0; border-radius: 14px; box-shadow: 0 6px 20px rgba(7,59,51,.08); height: 100%; }
    .fee-box { background: #eef7f4; border-radius: 10px; padding: 8px 12px; text-align: center; min-width: 96px; }
    .fee-box small { color: #1a8a74; font-weight: 700; letter-spacing: .06em; }
    .info-row { background: #f5faf8; border-radius: 10px; padding: 8px 12px; font-size: .9rem; }
    .tag { display: inline-block; border: 1px solid #b8dcd2; color: #0f5f52; border-radius: 999px; padding: 2px 10px; font-size: .78rem; margin: 2px; }
</style>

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
            <div class="filter-card">
                <h6><i class="bi bi-funnel me-1 text-success"></i>Refine tutor search</h6>
                <a href="{{ route('teachers.search') }}" class="small text-muted">Clear all filters</a>
            </div>

            <div class="filter-card">
                <h6><i class="bi bi-geo-alt me-1 text-success"></i>Location</h6>
                <div class="filter-list">
                    <div class="form-check"><input class="form-check-input" type="radio" name="location" value="" id="loc-any" @checked(empty($filters['location'])) onchange="this.form.submit()"><label class="form-check-label" for="loc-any">Any</label></div>
                    @foreach($locations as $loc)
                        <div class="form-check"><input class="form-check-input" type="radio" name="location" value="{{ $loc }}" id="loc-{{ $loop->index }}" @checked(($filters['location'] ?? '') === $loc) onchange="this.form.submit()"><label class="form-check-label" for="loc-{{ $loop->index }}">{{ $loc }}</label></div>
                    @endforeach
                </div>
            </div>

            <div class="filter-card">
                <h6><i class="bi bi-mortarboard me-1 text-success"></i>Class</h6>
                <div class="filter-list">
                    <div class="form-check"><input class="form-check-input" type="radio" name="class" value="" id="cls-any" @checked(empty($filters['class'])) onchange="this.form.submit()"><label class="form-check-label" for="cls-any">Any</label></div>
                    @foreach($classes as $cls)
                        <div class="form-check"><input class="form-check-input" type="radio" name="class" value="{{ $cls }}" id="cls-{{ $loop->index }}" @checked(($filters['class'] ?? '') === $cls) onchange="this.form.submit()"><label class="form-check-label" for="cls-{{ $loop->index }}">{{ $cls }}</label></div>
                    @endforeach
                </div>
            </div>

            <div class="filter-card">
                <h6><i class="bi bi-book me-1 text-success"></i>Subject</h6>
                <div class="filter-list">
                    <div class="form-check"><input class="form-check-input" type="radio" name="subject" value="" id="sub-any" @checked(empty($filters['subject'])) onchange="this.form.submit()"><label class="form-check-label" for="sub-any">Any</label></div>
                    @foreach($subjects as $sub)
                        <div class="form-check"><input class="form-check-input" type="radio" name="subject" value="{{ $sub }}" id="sub-{{ $loop->index }}" @checked(($filters['subject'] ?? '') === $sub) onchange="this.form.submit()"><label class="form-check-label" for="sub-{{ $loop->index }}">{{ $sub }}</label></div>
                    @endforeach
                </div>
            </div>
        </aside>

        <div class="col-lg-9">
            <div class="row g-4">
                @forelse($teachers as $t)
                    <div class="col-md-6">
                        <div class="card teacher-card p-4">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <h5 class="fw-bold mb-0">{{ $t->fullName() }}</h5>
                                    <small class="text-success">{{ $t->qualifications ?: 'Qualification not listed' }}</small>
                                </div>
                                <div class="fee-box">
                                    <small>FEES</small>
                                    <div class="fw-bold">₹{{ number_format($t->expected_fees, 0) }}</div>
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
                            <a href="{{ route('login') }}" class="btn btn-hth w-100 mt-auto">Sign in to contact <i class="bi bi-arrow-right ms-1"></i></a>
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
