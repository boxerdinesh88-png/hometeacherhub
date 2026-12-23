@extends('layouts.admin')
@section('title', 'Transactions')
@section('header', 'Welcome')
@section('content')
<div class="row g-3 mb-4">
    @foreach($cards as [$icon, $label, $n, $total])
        <div class="col-6 col-md-4 col-xxl-2"><div class="card-w line text-center h-100 p-3"><div class="fs-4" aria-hidden="true">{{ $icon }}</div><div class="fs-5 fw-bold">{{ $n }}</div><div class="small text-secondary">{{ $label }}</div><div class="fw-semibold mt-1">₹{{ number_format($total, 2) }}</div></div></div>
    @endforeach
</div>
@include('admin.partials.transaction-filter', ['title' => 'Filter Transactions', 'statusLabel' => 'Status', 'column' => 'status', 'options' => ['Completed', 'Pending', 'Failed'], 'all' => 'All Status'])
<div class="card-w line p-0 overflow-hidden">
    <div class="px-4 py-3 border-bottom" style="background:#f3f4f6"><h2 class="fs-5 d-inline mb-0">Transaction Records</h2> <small class="ms-2 fw-semibold text-secondary">({{ $transactions->total() }} total)</small></div>
    <div class="scroll-x"><table class="gt" style="box-shadow:none">
        <thead><tr>@foreach(['ID', 'User', 'Email', 'Amount', 'Plan', 'Status', 'Assigned To', 'Payment ID', 'Date'] as $h)<th class="border-0">{{ $h }}</th>@endforeach</tr></thead>
        <tbody>
        @forelse($transactions as $t)
            <tr>@php($cell = 'class="border-0 border-top"')
                <td {!! $cell !!}>#{{ $t->id }}</td><td {!! $cell !!}><strong class="fw-semibold">{{ $t->teacher->fullName() }}</strong><div class="hint">{{ $t->teacher->email }}</div></td><td {!! $cell !!}>{{ $t->email }}</td>
                <td {!! $cell !!}><strong class="fw-semibold">₹{{ number_format($t->amount, 2) }}</strong></td><td {!! $cell !!}>{{ $t->plan_label }}</td>
                <td {!! $cell !!}><span style="color:{{ ['Completed' => '#15803d', 'Failed' => '#dc2626'][$t->status] ?? '#a16207' }}">{{ $t->status }}</span></td><td {!! $cell !!}>{{ $t->assignedTo?->name ?? 'N/A' }}</td>
                <td {!! $cell !!}><code class="pill box text-dark" style="font-size:12px">{{ $t->payment_id }}</code></td><td class="border-0 border-top text-nowrap">{{ $t->created_at->format('M d, Y') }}<div class="hint">{{ $t->created_at->format('H:i') }}</div></td>
            </tr>
        @empty<tr><td colspan="9" class="text-center border-0">No transactions found.</td></tr>@endforelse
        </tbody>
    </table></div>
</div>
{{ $transactions->links('admin.partials.pagination') }}
@endsection
