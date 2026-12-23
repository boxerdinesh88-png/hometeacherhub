@extends('layouts.admin')
@section('title', 'Messages')
@section('content')
<div class="card-w mb-4 scroll-x">
    <h2 class="h6">Contact messages and tutor requests</h2>
    <table class="table table-sm align-middle mb-0">
        <thead><tr><th>Date</th><th>From</th><th>About tutor</th><th>Message</th></tr></thead>
        <tbody>
        @forelse($messages as $m)
            <tr>
                <td class="text-nowrap">{{ $m->created_at->format('Y-m-d H:i') }}</td>
                <td>{{ $m->name }}<br><small>{{ $m->email }}<br>{{ $m->phone }}</small></td>
                <td>{{ $m->teacher?->fullName() ?? '—' }}</td>
                <td style="white-space:pre-wrap;overflow-wrap:anywhere">{{ $m->message }}</td>
            </tr>
        @empty<tr><td colspan="4" class="text-muted">No messages yet.</td></tr>@endforelse
        </tbody>
    </table>
    <div class="mt-3">{{ $messages->appends(request()->only('payments'))->links('admin.partials.pagination') }}</div>
</div>
<div class="card-w scroll-x">
    <h2 class="h6">Pay Online requests</h2>
    <table class="table table-sm align-middle mb-0">
        <thead><tr><th>Date</th><th>From</th><th>Phone</th><th>Amount (₹)</th></tr></thead>
        <tbody>
        @forelse($payments as $p)
            <tr><td class="text-nowrap">{{ $p->created_at->format('Y-m-d H:i') }}</td><td>{{ $p->full_name }}<br><small>{{ $p->email }}</small></td><td>{{ $p->phone }}</td><td>{{ number_format($p->amount, 2) }}</td></tr>
        @empty<tr><td colspan="4" class="text-muted">No payment requests yet.</td></tr>@endforelse
        </tbody>
    </table>
    <div class="mt-3">{{ $payments->appends(request()->only('messages'))->links('admin.partials.pagination') }}</div>
</div>
@endsection
