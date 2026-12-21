@extends('layouts.app')
@section('title', 'Online Payment')
@section('content')
<div class="text-center mb-4">
    <div class="small fw-bold text-success text-uppercase" style="letter-spacing:.12em">Online Payment</div>
    <h2 class="fw-bold" style="color:#0b2e27">Submit a Payment Request</h2>
    <p class="text-muted mx-auto" style="max-width:620px">Send us your details and the amount. Our team confirms each request and contacts you with payment instructions. This page does not collect card numbers.</p>
</div>
<div class="row justify-content-center g-4">
    <div class="col-lg-5">
        <div class="card card-hth p-4">
            @if(session('ok'))<div class="alert alert-success small">{{ session('ok') }}</div>@endif
            <form method="post" action="{{ route('payonline.store') }}">
                @csrf
                <div class="mb-3"><label class="form-label">Full Name</label>
                    <input name="full_name" value="{{ old('full_name') }}" class="form-control" placeholder="John Doe" required></div>
                <div class="mb-3"><label class="form-label">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="john@example.com" required></div>
                <div class="mb-3"><label class="form-label">Phone Number</label>
                    <input name="phone" value="{{ old('phone') }}" class="form-control" placeholder="9876543210" required></div>
                <div class="mb-3"><label class="form-label">Amount (₹)</label>
                    <input type="number" step="0.01" min="1" name="amount" value="{{ old('amount') }}" class="form-control" placeholder="4000" required></div>
                @error('amount')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                <button class="btn btn-hth w-100">Submit Request</button>
                <p class="text-center small text-muted mt-3 mb-0">Your details are used only to confirm this payment.</p>
            </form>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card card-hth p-4">
            <h5 class="fw-bold mb-3">How it works</h5>
            <ol class="ps-3 mb-0">
                <li class="mb-2">Submit your name, contact details and amount.</li>
                <li class="mb-2">Our team reviews the request and contacts you.</li>
                <li class="mb-2">You receive payment instructions and confirmation.</li>
            </ol>
        </div>
    </div>
</div>
@endsection
