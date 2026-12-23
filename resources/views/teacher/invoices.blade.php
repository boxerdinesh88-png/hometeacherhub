@extends('layouts.teacher')
@section('title', 'Invoices')
@section('heading', 'Invoice Table')
@section('content')
<div class="panel p-0"><div class="table-responsive">
<table class="table mb-0 align-middle small">
    <thead><tr><th class="ps-3">Unique ID</th><th>Name</th><th>Email</th><th>Plan</th><th>Views Earned</th><th>Transaction ID</th><th>Amount</th><th>Status</th><th>Invoice</th></tr></thead>
    <tbody>
    @forelse($transactions as $t)
        @php($done = $t->status === 'Completed')
        <tr>
            <td class="ps-3">#{{ $t->id }}</td>
            <td>{{ $teacher->fullName() }}</td>
            <td>{{ $t->email }}</td>
            <td>{{ $t->plan_label }}</td>
            <td>{{ $done ? ($t->contact_limit ?? $t->plan?->students ?? 0) : 0 }}</td>
            <td class="text-break">{{ $t->payment_id }}</td>
            <td>₹{{ number_format($t->amount, 2) }}</td>
            <td>
                @if($done)<strong class="text-success">Approved</strong>
                @elseif($t->verification_status === 'Rejected')<strong class="text-danger">Rejected</strong>
                @else<strong class="text-warning-emphasis">In Progress</strong><div class="badge text-bg-warning"><i class="bi bi-hourglass-split me-1"></i>Admin Approval Pending</div>@endif
            </td>
            <td>
                @if($done)<a class="btn btn-dark btn-sm text-nowrap" href="{{ route('teacher.invoice', $t->id) }}">Download PDF</a>
                @else<button class="btn btn-secondary btn-sm text-nowrap" disabled>Download PDF</button>@endif
            </td>
        </tr>
    @empty
        <tr><td colspan="9" class="text-secondary text-center py-4">No invoices yet.</td></tr>
    @endforelse
    </tbody>
</table>
</div></div>
@endsection
