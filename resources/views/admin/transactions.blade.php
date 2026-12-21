@extends('layouts.admin')
@section('title', 'Transaction List')
@section('content')
<div class="panel">
<table class="table table-sm align-middle mb-0">
    <thead><tr><th>Email</th><th>Amount (₹)</th><th>Plan</th><th>Payment ID</th><th>Status</th><th>Timestamp</th><th></th></tr></thead>
    <tbody>
    @foreach($transactions as $t)
        <tr>
            <td>{{ $t->email }}</td>
            <td>{{ number_format($t->amount, 2) }}</td>
            <td>{{ $t->plan_label }}</td>
            <td><code>{{ $t->payment_id }}</code></td>
            <td><span class="badge {{ $t->status === 'Completed' ? 'bg-success' : 'bg-warning text-dark' }}">{{ $t->status }}</span></td>
            <td>{{ $t->created_at->format('Y-m-d H:i') }}</td>
            <td>
                @if($t->status === 'Pending')
                    <form method="post" action="{{ route('admin.transactions.approve', $t) }}">
                        @csrf
                        <button class="btn btn-primary btn-sm">Approve</button>
                    </form>
                @endif
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
<div class="mt-3">{{ $transactions->links() }}</div>
@endsection
