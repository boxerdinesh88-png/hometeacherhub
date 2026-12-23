@extends('layouts.admin')
@section('title', 'Dashboard')
@section('header', 'Dashboard Overview')
@section('content')
<style>
    .hello { background: linear-gradient(120deg, #1e3a8a, #2563eb); color: #fff; border-radius: 12px; padding: 24px 28px; display: flex; flex-wrap: wrap; gap: 16px; justify-content: space-between; align-items: center; } .hello h2 { font-size: 24px; font-weight: 700; margin: 0 0 4px; } .hello p { margin: 0; color: #dbeafe; }
    .hello .b { background: #fff; color: #1d4ed8; font-weight: 600; } .hello .b.ghost { background: transparent; color: #fff; border: 1px solid #93c5fd; }
    .stat-link { color: inherit; transition: .2s; } .stat-link:hover { box-shadow: 0 8px 18px rgba(0,0,0,.1); transform: translateY(-2px); } .stat .more { font-size: 13px; color: #6b7280; }
    .bars { display: flex; gap: 4px; } .bar-col { flex: 1; min-width: 0; position: relative; text-align: center; outline: 0; } .bar-area { height: 170px; display: flex; flex-direction: column; justify-content: flex-end; align-items: center; border-bottom: 1px solid #d1d5db; padding-top: 22px; }
    .bar { width: 70%; max-width: 36px; background: #2563eb; border-radius: 4px 4px 0 0; } .bar-col:hover .bar, .bar-col:focus .bar { background: #1e40af; } .bar-top { font-size: 12px; font-weight: 600; white-space: nowrap; } .bar-label { font-size: 12px; color: #6b7280; padding-top: 6px; white-space: nowrap; display: flex; justify-content: center; }
    .bar-tip { display: none; position: absolute; bottom: 100%; left: 50%; transform: translateX(-50%); background: #111827; color: #fff; font-size: 12px; padding: 6px 10px; border-radius: 6px; white-space: nowrap; z-index: 5; } .bar-tip strong { display: block; font-size: 14px; } .bar-col:hover .bar-tip, .bar-col:focus .bar-tip { display: block; }
    .bar-col:last-child .bar-tip { left: auto; right: 0; transform: none; }
    .feed > div { display: flex; justify-content: space-between; gap: 12px; padding: 12px 0; border-top: 1px solid #f3f4f6; font-size: 14px; } .feed > div:first-child { border: 0; } .feed > div > :first-child { min-width: 0; overflow-wrap: anywhere; }
</style>
@php($hour = now()->hour)
<section class="hello mb-4">
    <div><h2>{{ $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening') }}, {{ auth()->user()->name }}</h2><p>Welcome to your dashboard. {{ now()->format('l, j F Y') }}</p></div>
    <div class="d-flex flex-wrap gap-2">@can('enquiries.create')<a class="b" href="{{ route('admin.enquiries.create') }}">Create Enquiry</a>@endcan @can('teachers.create')<a class="b ghost" href="{{ route('admin.teachers.create') }}">Create Teacher</a>@endcan</div>
</section>
@if($cards)
<div class="row g-3 mb-4">
    @foreach($cards as [$label, $n, $more, $icon, $color, $url])
        <div class="col-sm-6 col-xl"><a class="card-w stat stat-link h-100 p-3" href="{{ $url }}"><span class="ic {{ $color }}">@include('admin.partials.icon', ['i' => $icon, 'size' => 24])</span><span><small>{{ $label }}</small><strong>{{ $n }}</strong><span class="more d-block">{{ $more }}</span></span></a></div>
    @endforeach
</div>
@else<div class="card-w text-center text-secondary">Your role has no pages yet. Please ask an admin to give you access.</div>@endif
<div class="row g-4 mb-4">
    @if($days)<div class="col-lg-7">@include('admin.partials.bars', ['title' => 'New enquiries', 'sub' => 'Last 14 days', 'rows' => $days, 'every' => 3])</div>@endif
    @if($months)<div class="col-lg-5">@include('admin.partials.bars', ['title' => 'Payments received', 'sub' => 'Approved payments, last 6 months', 'rows' => $months, 'prefix' => '₹'])</div>@endif
</div>
<div class="row g-4">
    @if($enquiries)<div class="col-lg"><div class="card-w h-100"><div class="d-flex justify-content-between"><h2 class="fs-5">Latest enquiries</h2><a class="small" href="{{ route('admin.enquiries') }}">View all</a></div><div class="feed">
        @forelse($enquiries as $e)<div><span><strong class="fw-semibold">{{ $e->student_name }}</strong><br><span class="hint">{{ $e->classLabel() }} · {{ \Illuminate\Support\Str::limit($e->subjects, 40) }}</span></span><span class="text-end text-nowrap"><span class="pill {{ $e->status === 'Open' ? 'green' : 'red' }}">{{ $e->status }}</span><br><span class="hint">{{ $e->created_at->diffForHumans(short: true) }}</span></span></div>@empty<div class="hint">No enquiries yet.</div>@endforelse
    </div></div></div>@endif
    @if($payments)<div class="col-lg"><div class="card-w h-100"><div class="d-flex justify-content-between"><h2 class="fs-5">Payments to verify</h2><a class="small" href="{{ route('admin.verification') }}">View all</a></div><div class="feed">
        @forelse($payments as $t)<div><span><strong class="fw-semibold">{{ $t->teacher->fullName() }}</strong><br><span class="hint">{{ $t->plan_label }}</span></span><span class="text-end text-nowrap"><strong class="fw-semibold">₹{{ number_format($t->amount, 2) }}</strong><br><span class="hint">{{ $t->created_at->diffForHumans(short: true) }}</span></span></div>@empty<div class="hint">Nothing is waiting.</div>@endforelse
    </div></div></div>@endif
    @if($followUps)<div class="col-lg"><div class="card-w h-100"><div class="d-flex justify-content-between"><h2 class="fs-5">Follow up again</h2><a class="small" href="{{ route('admin.clients.mine') }}">My Clients</a></div><div class="feed">
        @forelse($followUps as $t)<div><span>@can('teachers.view')<a class="fw-semibold" href="{{ route('admin.teachers.edit', $t) }}">{{ $t->fullName() }}</a>@else<strong>{{ $t->fullName() }}</strong>@endcan<br><span class="hint">{{ $t->phone }}</span></span><span class="text-end">@include('admin.partials.status', ['status' => $t->latestFollowUp->status])<br><span class="hint">{{ (int) $t->latestFollowUp->updated_at->diffInDays() }} days ago</span></span></div>@empty<div class="hint">All your clients are up to date.</div>@endforelse
    </div></div></div>@endif
</div>
@endsection
