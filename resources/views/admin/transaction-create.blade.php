@extends('layouts.admin')
@section('title', 'Create Transaction')
@section('content')
<form method="post" action="{{ route('admin.teachers.transactions.store', $teacher) }}" class="card-w soft">@csrf
    <div class="mb-3"><label class="form-label" for="plan_id">Plan</label><select name="plan_id" id="plan_id" class="form-select" required>@foreach($plans as $p)<option value="{{ $p->id }}" data-price="{{ $p->price }}" data-leads="{{ $p->students }}" @selected((int) old('plan_id') === $p->id)>{{ $p->name }}</option>@endforeach</select></div>
    <div class="mb-3"><label class="form-label" for="amount">Price (₹)</label><input type="number" step="0.01" min="0" name="amount" id="amount" value="{{ old('amount', $plans->first()?->price) }}" class="form-control" required></div>
    <div class="mb-3"><label class="form-label" for="start_date">Start Date</label><input type="date" name="start_date" id="start_date" value="{{ old('start_date') }}" class="form-control"></div>
    <div class="mb-3"><label class="form-label" for="end_date">End Date</label><input type="date" name="end_date" id="end_date" value="{{ old('end_date') }}" class="form-control"><div class="hint">Leave the dates empty to start on the day of approval, for the plan's own validity.</div></div>
    <div class="mb-3"><label class="form-label" for="contact_limit">Contact Limit</label><input type="number" min="1" name="contact_limit" id="contact_limit" value="{{ old('contact_limit') }}" class="form-control" placeholder="{{ $plans->first()?->students }}"></div>
    <div class="mb-3"><label class="form-label" for="email">Email</label><input type="email" name="email" id="email" value="{{ old('email', $teacher->email) }}" class="form-control" required></div>
    <div class="d-flex justify-content-between"><a href="{{ route('admin.teachers.transactions', $teacher) }}" class="b gray5">Cancel</a><button class="b blue6">Create</button></div>
</form>
@push('scripts')
<script>
    document.getElementById('plan_id').addEventListener('change', e => {
        const o = e.target.selectedOptions[0]; document.getElementById('amount').value = o.dataset.price; document.getElementById('contact_limit').placeholder = o.dataset.leads;
    });
</script>
@endpush
@endsection
