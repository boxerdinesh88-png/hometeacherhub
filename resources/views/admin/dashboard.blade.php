@extends('layouts.admin')
@section('title', 'Dashboard Overview')
@section('content')
<p class="text-muted">Welcome to your dashboard.</p>
<div class="row g-3">
    <div class="col-md-3"><div class="panel"><small class="text-muted">Teachers</small><h3>{{ $teachers }}</h3></div></div>
    <div class="col-md-3"><div class="panel"><small class="text-muted">Open Enquiries</small><h3>{{ $openEnquiries }}</h3></div></div>
    <div class="col-md-3"><div class="panel"><small class="text-muted">Payments Pending</small><h3>{{ $pendingTransactions }}</h3></div></div>
    <div class="col-md-3"><div class="panel"><small class="text-muted">Active Subscriptions</small><h3>{{ $activeSubscriptions }}</h3></div></div>
</div>
@endsection
