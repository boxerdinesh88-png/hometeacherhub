@extends('layouts.app')
@section('title', $title.' · Home Teachers Hub')
@section('hero')<header class="page-hero"><h1 class="display-5 fw-bold">{{ $title }}</h1><p class="lead mb-0">{{ $subtitle }}</p></header>@endsection
@section('content')
<div class="mx-auto py-4" style="max-width:760px">
    @foreach($sections as [$heading, $text])
        <h2 class="lp-title h4">{{ $heading }}</h2><p class="mb-4">{{ $text }}</p>
    @endforeach
    <div class="card card-hth p-4 text-center">
        <h2 class="h5 fw-bold">Questions?</h2><p class="text-muted">Our team is happy to explain anything on this page.</p>
        <div><a href="{{ route('contact') }}" class="btn btn-hth">Contact Us</a></div>
    </div>
</div>
@endsection
