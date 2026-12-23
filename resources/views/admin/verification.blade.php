@extends('layouts.admin')
@section('title', 'Transaction Verification')
@section('header', 'Welcome')
@section('content')
<h2 class="h4 fw-bold">Transaction Assignment Verification</h2>
<p class="text-secondary my-3">Staff assign transactions to themselves on the teacher transactions page. Verify or reject payments here. The teacher's plan starts when you approve.</p>
@include('admin.partials.transaction-filter', ['title' => 'Filter Payments', 'statusLabel' => 'Assignment Status', 'column' => 'verification_status', 'options' => ['Pending', 'Approved', 'Rejected'], 'all' => null])
<div class="card-w line p-0 scroll-x"><table class="lt">
    <thead><tr>@foreach(['Actions', 'Payment ID', 'Teacher', 'Email', 'Plan', 'Amount', 'Assigned To', 'Status', 'Date'] as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
    <tbody>
    @forelse($transactions as $t)
        <tr>
            <td class="text-nowrap">
                @if($t->verification_status === 'Pending')
                    @can('payment_verification.edit')
                        <form method="post" action="{{ route('admin.transactions.approve', $t) }}" class="d-inline" data-confirm="Approve ₹{{ number_format($t->amount, 2) }} from {{ $t->teacher->fullName() }}? The plan starts now.">@csrf<button class="act g px-2" title="Approve" aria-label="Approve">@include('admin.partials.icon', ['i' => 'check'])</button></form>
                        <form method="post" action="{{ route('admin.transactions.reject', $t) }}" class="d-inline" data-confirm="Reject this payment?">@csrf<button class="act r px-2" title="Reject" aria-label="Reject">@include('admin.partials.icon', ['i' => 'close'])</button></form>
                    @endcan
                @endif
                @can('payment_verification.view')<a class="act px-2" href="{{ route('admin.verification.edit', $t) }}" title="View/Edit" aria-label="View or edit">@include('admin.partials.icon', ['i' => 'eye'])</a>@endcan
            </td>
            <td class="fw-semibold">{{ $t->payment_id }}</td><td>{{ $t->teacher->fullName() }}</td><td class="text-secondary">{{ $t->email }}</td><td class="text-secondary">{{ $t->plan_label }}</td><td class="fw-semibold">₹{{ number_format($t->amount, 2) }}</td><td>{{ $t->assignedTo?->name ?? '—' }}</td>
            <td><span class="pill {{ ['Approved' => 'green', 'Rejected' => 'red'][$t->verification_status] ?? 'yellow' }}">{{ $t->verification_status === 'Pending' ? 'Pending Verification' : $t->verification_status }}</span></td>
            <td class="text-secondary text-nowrap">{{ $t->created_at->format('M d, Y H:i') }}</td>
        </tr>
    @empty<tr><td colspan="9" class="text-center text-secondary">No payments found.</td></tr>@endforelse
    </tbody>
</table></div>
{{ $transactions->links('admin.partials.pagination') }}
@endsection
