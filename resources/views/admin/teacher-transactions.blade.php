@extends('layouts.admin')
@section('title', 'Transaction List')
@section('content')
<p class="hint mb-2"><a href="{{ route('admin.teachers.edit', $teacher) }}">{{ $teacher->fullName() }}</a> · Tutor ID {{ $teacher->id }}</p>
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    @include('admin.partials.search', ['placeholder' => 'Search transactions...'])
    @can('transactions.create')<a href="{{ route('admin.teachers.transactions.create', $teacher) }}" class="b sq green5">Create Transaction</a>@endcan
</div>
<div class="scroll-x bg-white"><table class="gt" style="box-shadow:none">
    <thead><tr>@foreach(['Email', 'Amount (₹)', 'Plan', 'Payment ID', 'Status', 'Assigned To (Employee)', 'Timestamp'] as $h)<th class="border-0 small">{{ $h }}</th>@endforeach</tr></thead>
    <tbody>
    @forelse($transactions as $t)
        <tr>
            <td class="border-0">{{ $t->email }}</td><td class="border-0">{{ $t->amount }}</td><td class="border-0">{{ $t->plan_label }}</td><td class="border-0">{{ $t->payment_id }}</td><td class="border-0">{{ $t->status }}</td>
            <td class="border-0">@can('transactions.edit')
                <form method="post" action="{{ route('admin.transactions.assign', $t) }}" class="d-flex gap-2">@csrf @method('PUT')
                    <select name="assigned_to" class="form-select form-select-sm py-1" style="width:150px" aria-label="Assigned to"><option value="">Your name</option>@foreach($staff as $id => $n)<option value="{{ $id }}" @selected($t->assigned_to === $id)>{{ $n }}</option>@endforeach @if($t->assigned_to && ! $staff->has($t->assigned_to))<option value="{{ $t->assigned_to }}" selected>{{ $t->assignedTo?->name }}</option>@endif</select>
                    <button class="b blue px-2 py-1 small sq fw-normal">Save</button></form>
            @else{{ $t->assignedTo?->name ?? '—' }}@endcan</td>
            <td class="border-0 text-nowrap">{{ $t->created_at->format('Y-m-d H:i') }}</td>
        </tr>
    @empty<tr><td colspan="7" class="text-center border-0">No transactions found.</td></tr>@endforelse
    </tbody>
</table></div>
{{ $transactions->links('admin.partials.pagination') }}
@endsection
