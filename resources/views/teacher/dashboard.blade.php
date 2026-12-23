@extends('layouts.teacher')
@section('title', 'Dashboard')
@section('content')
@php($pct = $total ? round($used / $total * 100) : 0)
<style>
    .stat-icon { width: 40px; height: 40px; border-radius: 50%; display: grid; place-items: center; flex: none; }
    .chart { display: grid; grid-template-columns: auto 1fr; column-gap: 8px; font-size: 12px; color: #64748b; }
    .chart .axis { display: flex; flex-direction: column; justify-content: space-between; text-align: right; line-height: 1; margin: -6px 0; height: 232px; }
    .chart .plot { display: flex; align-items: flex-end; height: 220px; border-bottom: 1px solid #94a3b8; background: repeating-linear-gradient(#e2e8f0 0 1px, transparent 1px 55px); }
    .chart .slot { flex: 1; height: 100%; display: flex; align-items: flex-end; justify-content: center; }
    .chart .bar { width: 70%; max-width: 36px; background: #3b82f6; border-radius: 4px 4px 0 0; }
    .chart .slot:hover .bar, .chart .slot:focus .bar { background: #1d4ed8; }
    .chart .labels { grid-column: 2; display: flex; padding-top: 6px; }
    .chart .labels span { flex: 1; text-align: center; }
    .donut { width: 150px; height: 150px; border-radius: 50%; display: grid; place-items: center; background: conic-gradient(#3b82f6 {{ $pct }}%, #e2e8f0 0); }
    .donut div { width: 100px; height: 100px; border-radius: 50%; background: #fff; display: grid; place-items: center; font-weight: 700; font-size: 1.25rem; }
    .dot { display: inline-block; width: 10px; height: 10px; border-radius: 50%; margin-right: 6px; }
</style>
<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="panel h-100 d-flex justify-content-between">
        <div><small class="text-secondary">Total Enquiries Opened</small><div class="h4 fw-bold my-1">{{ $opened }}</div><small class="text-secondary">+{{ $thisMonth }} this month</small></div>
        <span class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-eye"></i></span>
    </div></div>
    <div class="col-md-4"><div class="panel h-100">
        <div class="d-flex justify-content-between">
            <div><small class="text-secondary">Enquiry Usage</small><div class="h4 fw-bold my-1">{{ $pct }}%</div></div>
            <span class="stat-icon bg-warning-subtle text-warning-emphasis"><i class="bi bi-ticket-perforated"></i></span>
        </div>
        <div class="progress my-2" style="height: 6px" role="progressbar" aria-label="Enquiry usage" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100"><div class="progress-bar" style="width: {{ $pct }}%"></div></div>
        <small class="text-secondary">{{ $used }} of {{ $total }} enquiries used</small>
        @unless($total)<a class="small ms-1" href="{{ route('teacher.plans') }}">Choose a plan</a>@endunless
    </div></div>
    <div class="col-md-4"><div class="panel h-100 d-flex justify-content-between">
        <div><small class="text-secondary">This Month's Enquiries</small><div class="h4 fw-bold my-1">{{ $thisMonth }}</div>
            <small class="text-secondary">{{ $change === null ? 'No enquiries last month' : sprintf('%+d%% compared to last month', $change) }}</small></div>
        <span class="stat-icon bg-success-subtle text-success"><i class="bi bi-clock"></i></span>
    </div></div>
</div>
<div class="row g-3 mb-3">
    <div class="col-lg-8"><div class="panel h-100">
        <h2 class="h6 fw-bold mb-3">Enquiries Over Time</h2>
        <ul class="nav nav-pills tab-bar d-inline-flex small mb-4" role="tablist">
            @foreach($charts as $name => $bars)
                <li class="nav-item" role="presentation"><button type="button" class="nav-link py-1 {{ $loop->first ? 'active' : '' }}" data-bs-toggle="pill" data-bs-target="#chart-{{ $name }}" role="tab" aria-controls="chart-{{ $name }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">{{ $name }}</button></li>
            @endforeach
        </ul>
        <div class="tab-content">
            @foreach($charts as $name => $bars)
                @php($top = max(4, (int) ceil(max($bars) / 4) * 4))
                <div class="tab-pane {{ $loop->first ? 'show active' : '' }}" id="chart-{{ $name }}" role="tabpanel">
                    <div class="chart">
                        <div class="axis" aria-hidden="true">@foreach([4, 3, 2, 1, 0] as $q)<span>{{ $top / 4 * $q }}</span>@endforeach</div>
                        <div class="plot">
                            @foreach($bars as $label => $n)
                                <div class="slot" tabindex="0" data-bs-toggle="tooltip" title="{{ $label }}: {{ $n }}"><div class="bar" style="height: {{ $n / $top * 100 }}%"></div></div>
                            @endforeach
                        </div>
                        <div class="labels" aria-hidden="true">@foreach($bars as $label => $n)<span>{{ $label }}</span>@endforeach</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div></div>
    <div class="col-lg-4"><div class="panel h-100 d-flex flex-column">
        <h2 class="h6 fw-bold mb-3">Enquiry Usage</h2>
        <div class="flex-grow-1 d-grid" style="place-items: center"><div class="donut" aria-hidden="true"><div>{{ $pct }}%</div></div></div>
        <div class="text-center small my-3"><span class="dot" style="background:#3b82f6"></span>Used <span class="dot ms-3" style="background:#e2e8f0"></span>Remaining</div>
        <dl class="small mb-0">
            @foreach(['Used Enquiries' => $used, 'Remaining Enquiries' => $total - $used, 'Total Enquiries' => $total] as $k => $n)
                <div class="d-flex justify-content-between py-1"><dt class="fw-normal">{{ $k }}</dt><dd class="mb-0">{{ $n }}</dd></div>
            @endforeach
        </dl>
    </div></div>
</div>
<div class="panel">
    <h2 class="h6 fw-bold mb-1">Applied Enquiries</h2>
    <p class="text-secondary small">View the details of the last 5 enquiries you have interacted with</p>
    <div class="table-responsive"><table class="table small mb-3">
        <thead><tr><th>Student Name</th><th>Phone Number</th><th>Viewed Date</th></tr></thead>
        <tbody>
        @foreach($recent as $v)
            <tr><td>{{ $v->enquiry->student_name }}</td><td>{{ $v->enquiry->phone }}</td><td>{{ $v->created_at->format('d M Y') }}</td></tr>
        @endforeach
        </tbody>
    </table></div>
    <div class="text-center"><a class="small" href="{{ route('teacher.applied') }}">View Applied Enquiries</a></div>
</div>
@endsection
