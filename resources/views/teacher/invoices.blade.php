@extends('layouts.teacher')
@section('title', 'Invoices')
@section('content')
<div class="panel">
<table class="table mb-0">
    <thead><tr><th>Unique ID</th><th>Plan</th><th>Amount</th><th>Transaction ID</th><th>Status</th><th>Date</th></tr></thead>
    <tbody>
    @forelse($transactions as $t)
        <tr>
            <td>#{{ $t->id }}</td>
            <td>{{ $t->plan_label }}</td>
            <td>₹{{ number_format($t->amount, 2) }}</td>
            <td><code>{{ $t->payment_id }}</code></td>
            <td>
                @if($t->status === 'Completed')
                    <span class="badge bg-success">Approved</span>
                @else
                    <span class="badge bg-warning text-dark">Admin Approval Pending</span>
                @endif
            </td>
            <td>{{ $t->created_at->format('d M Y') }}</td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-muted">No invoices yet.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection
