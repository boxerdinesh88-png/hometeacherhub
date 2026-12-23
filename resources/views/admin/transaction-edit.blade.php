@extends('layouts.admin')
@section('title', 'Edit Payment Verification')
@section('header', 'Welcome')
@section('content')
@php($locked = $t->verification_status !== 'Pending' || ! auth()->user()->can('payment_verification.edit'))
<div class="card-w line soft mx-auto" style="max-width:896px">
    <h2 class="h4 fw-bold mb-3">Edit Payment Verification</h2>
    <div class="rounded p-3 mb-4 small" style="background:#f9fafb"><strong>Payment ID:</strong> {{ $t->payment_id }}<br><strong>Teacher:</strong> {{ $t->teacher->fullName() }}<br><strong>Verification Status:</strong> {{ $t->verification_status }}<br><strong>Transaction Status:</strong> {{ $t->status }}</div>
    <form method="post" action="{{ route('admin.verification.update', $t) }}">@csrf @method('PUT')
        <fieldset class="row g-4" @disabled($locked)>
            <div class="col-md-6"><label class="form-label s" for="plan_id">Plan</label><select name="plan_id" id="plan_id" class="form-select"><option value="">{{ $t->plan_id ? 'Select Plan' : $t->plan_label.' (custom offer)' }}</option>@foreach($plans as $p)<option value="{{ $p->id }}" @selected((int) old('plan_id', $t->plan_id) === $p->id)>{{ $p->name }} - ₹{{ $p->price }}</option>@endforeach</select></div>
            <div class="col-md-6"><label class="form-label s" for="email">Email</label><input type="email" name="email" id="email" value="{{ old('email', $t->email) }}" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label s" for="amount">Amount</label><input type="number" step="0.01" min="0" name="amount" id="amount" value="{{ old('amount', $t->amount) }}" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label s" for="assigned_to">Assigned To</label><select name="assigned_to" id="assigned_to" class="form-select"><option value="">Nobody</option>@foreach($staff as $id => $n)<option value="{{ $id }}" @selected((int) old('assigned_to', $t->assigned_to) === $id)>{{ $n }}</option>@endforeach</select><div class="hint">Staff member this transaction is assigned to</div></div>
            <div class="col-md-6"><label class="form-label s" for="contact_limit">Contact Limit</label><input type="number" min="1" name="contact_limit" id="contact_limit" value="{{ old('contact_limit', $t->contact_limit) }}" class="form-control" placeholder="{{ $t->plan?->students }}"></div>
            <div class="col-md-6"><label class="form-label s" for="start_date">Start Date</label><input type="date" name="start_date" id="start_date" value="{{ old('start_date', $t->start_date?->format('Y-m-d')) }}" class="form-control"></div>
            <div class="col-md-6"><label class="form-label s" for="end_date">End Date</label><input type="date" name="end_date" id="end_date" value="{{ old('end_date', $t->end_date?->format('Y-m-d')) }}" class="form-control"></div>
        </fieldset>
        <p class="hint mt-3 mb-0">Empty limit or dates use the plan's own values from the day of approval.</p>
        <div class="d-flex justify-content-end gap-2 border-top pt-3 mt-3"><a href="{{ route('admin.verification') }}" class="b sq sm gray5">{{ $locked ? 'Back' : 'Cancel' }}</a>@unless($locked)<button class="b sq sm blue">Save Changes</button>@endunless</div>
    </form>
</div>
@endsection
