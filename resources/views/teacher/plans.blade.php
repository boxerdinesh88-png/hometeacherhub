@extends('layouts.teacher')
@section('title', 'Subscriptions')
@section('content')
<p class="text-muted">Choose the plan that best suits your tutoring needs.</p>
<div class="row g-3">
@foreach($plans as $plan)
    <div class="col-md-6 col-xl-3"><div class="panel h-100 d-flex flex-column">
        <h5>{{ $plan->name }}</h5>
        <div class="text-muted small">{{ $plan->students }} Students</div>
        <div class="text-muted small">Validity {{ $plan->validity_days }} days</div>
        <div class="fw-bold my-2">Price: ₹{{ number_format($plan->price, 2) }}</div>
        <ul class="small ps-3 flex-grow-1">
            @foreach($plan->features ?? [] as $f)<li>{{ $f }}</li>@endforeach
        </ul>
        <form method="post" action="{{ route('teacher.plans.choose', $plan) }}">
            @csrf
            <button class="btn btn-primary w-100">Select Plan</button>
        </form>
    </div></div>
@endforeach
</div>
@endsection
