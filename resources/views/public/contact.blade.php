@extends('layouts.app')
@section('title', 'Contact Us · Home Teachers Hub')
@section('content')
@php $details = array_filter([['bi-envelope', 'Email', config('site.email')], ['bi-telephone', 'Phone', config('site.phone')], ['bi-geo-alt', 'Address', config('site.address')]], fn ($d) => $d[2]); @endphp
<div class="card card-hth p-4 p-lg-5 mx-auto" style="max-width:960px">
    <h1 class="lp-title h2 text-center">{{ $tutor ? 'Contact '.$tutor->fullName() : 'Get in Touch' }}</h1>
    <p class="text-muted text-center mb-4">{{ $tutor ? 'Send your request. Our team will get back to you about this tutor.' : 'Have a question? Send us a message and we will reply soon.' }}</p>
    <div class="row g-4 justify-content-center">
        @if($details)
            <div class="col-md-5">
                @foreach($details as [$icon, $label, $value])
                    <div class="info-row d-flex gap-3 align-items-center p-3 mb-3"><span class="icon-disc"><i class="bi {{ $icon }}"></i></span><div class="text-break"><strong>{{ $label }}</strong><br>{{ $value }}</div></div>
                @endforeach
            </div>
        @endif
        <div class="col-md-7">
            <form method="post" action="{{ route('contact.store') }}">
                @csrf
                @if($tutor)<input type="hidden" name="teacher_id" value="{{ $tutor->id }}">@endif
                <label class="form-label" for="name">Full Name</label>
                <input id="name" name="name" value="{{ old('name') }}" class="form-control mb-3" maxlength="120" autocomplete="name" required>
                <label class="form-label" for="email">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control mb-3" autocomplete="email" required>
                <label class="form-label" for="phone">Phone Number{{ $tutor ? '' : ' (optional)' }}</label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" class="form-control mb-3" maxlength="20" autocomplete="tel" @required($tutor)>
                <label class="form-label" for="message">Message</label>
                <textarea id="message" name="message" rows="5" maxlength="2000" class="form-control mb-3" placeholder="{{ $tutor ? 'Class, subjects, area and preferred timing' : '' }}" required>{{ old('message') }}</textarea>
                <button class="btn btn-hth w-100">Send Message</button>
            </form>
        </div>
    </div>
</div>
@endsection
