{{-- $e: an open enquiry. Public, so never print the name, phone, email or message here. --}}
<div class="card card-hth h-100 p-4">
    <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
        <span class="badge rounded-pill text-white" style="background:#0f6b5a">{{ $e->classLabel() }}</span>
        @if($e->views_count >= 3)<span class="badge rounded-pill bg-warning-subtle text-dark border"><i class="bi bi-fire me-1"></i>Hot Lead</span>
        @elseif($e->created_at->gt(now()->subDays(3)))<span class="badge rounded-pill bg-success-subtle text-success border">New Enquiry</span>@endif
        <small class="text-muted ms-auto">{{ $e->created_at->diffForHumans() }}</small>
    </div>
    <dl class="row small mb-3">
        @foreach([
            ['bi-geo-alt', 'Location', $e->location ?: 'Shared on request'], ['bi-book', 'Subject', $e->subjects],
            ['bi-cash', 'Budget', $e->budget ?: 'Negotiable'], ['bi-laptop', 'Mode', $e->teaching_mode], ['bi-person', 'Preferred tutor', $e->gender_required],
        ] as [$icon, $label, $value])
            <dt class="col-5 fw-normal text-muted mb-1"><i class="bi {{ $icon }} me-2 text-success"></i>{{ $label }}</dt><dd class="col-7 fw-bold mb-1 text-break">{{ $value }}</dd>
        @endforeach
    </dl>
    <div class="info-row d-flex justify-content-between small mt-auto mb-3"><span>Lead #{{ $e->id }}</span><span>Interested: {{ $e->views_count }} {{ Str::plural('tutor', $e->views_count) }}</span></div>
    <a href="{{ route('teacher.leads') }}" class="btn btn-hth w-100">View Contact <i class="bi bi-arrow-right ms-1"></i></a>
</div>
