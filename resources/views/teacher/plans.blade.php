@extends('layouts.teacher')
@section('title', 'Subscriptions')
@section('heading', 'Pricing Plans')
@section('subtitle', 'Choose the plan that best suits your tutoring needs.')
@section('content')
<div class="row g-3">
@foreach($plans as $plan)
    <div class="col-md-6"><div class="panel h-100 d-flex flex-column">
        <h2 class="h5 fw-bold">{{ $plan->name }}</h2>
        <div class="text-secondary small">{{ $plan->students }} Students</div>
        <div class="text-secondary small">Validity {{ $plan->validity_days }} days</div>
        <div class="fw-bold border-bottom pb-3 mb-3">Price: ₹{{ number_format($plan->price, 2) }}</div>
        <ul class="list-unstyled small flex-grow-1">
            @foreach($plan->features ?? [] as $f)<li class="mb-2"><i class="bi bi-check-lg text-success me-2"></i>{{ $f }}</li>@endforeach
        </ul>
        <form method="post" action="{{ route('teacher.plans.choose', $plan) }}">@csrf<button class="btn btn-primary w-100">Select Plan</button></form>
    </div></div>
@endforeach
</div>
@endsection
