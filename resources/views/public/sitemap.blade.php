@extends('layouts.app')
@section('title', 'Sitemap · Home Teachers Hub')
@section('content')
<h1 class="lp-title h2 mb-4">Sitemap</h1>
<div class="row g-4">
    @foreach([
        'Find a teacher or student' => [['Home', route('home')], ['Search Teachers', route('teachers.search')], ['Search Students', route('students')], ['Post Requirement', route('forms')], ['Pay Online', route('payonline')]],
        'For tutors' => [['Register as a Tutor', route('tutor.register')], ['Sign In', route('login')], ['Forgot Password', route('password.request')], ['Testimonials and FAQ', route('testimonials')]],
        'Company and policies' => [['About', route('about')], ['Contact Us', route('contact')], ['Privacy Policy', route('privacy')], ['Terms & Conditions', route('terms')], ['Refund and Cancellation', route('refund')], ['Paid Subscriber Policy', route('policy', 'paid-subscriber')], ['Cookie Policy', route('policy', 'cookie')], ['Disclaimer Policy', route('policy', 'disclaimer')], ['Copyright Policy', route('policy', 'copyright')]],
    ] as $heading => $links)
        <div class="col-md-4"><div class="card card-hth p-4 h-100"><h2 class="h5 fw-bold">{{ $heading }}</h2><ul class="mb-0">@foreach($links as [$l, $u])<li class="my-1"><a class="text-success" href="{{ $u }}">{{ $l }}</a></li>@endforeach</ul></div></div>
    @endforeach
</div>
@endsection
