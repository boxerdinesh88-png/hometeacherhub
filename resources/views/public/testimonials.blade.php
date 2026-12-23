@extends('layouts.app')
@section('title', 'Testimonials · Home Teachers Hub')
@section('content')
<section class="card card-hth p-4 p-lg-5 text-center">
    <div class="lp-kicker">Testimonials</div>
    <h1 class="lp-title display-6">What our <span>Tutors Say</span></h1>
    <p class="text-muted">How teachers use HomeTeacherHub to find students and grow their classes.</p>
    <div><a href="{{ route('tutor.register') }}" class="btn btn-hth m-1">Become a Tutor</a><a href="{{ route('contact') }}" class="btn btn-outline-success m-1">Talk to Support</a></div>
</section>
<div class="row g-4 my-2">
    @foreach([['bi-people', 'Enquiries near you', 'Pick the subjects and classes you teach and see matching students.'], ['bi-calendar-week', 'Your own schedule', 'Teach at home, at the student’s place or online, at hours you choose.'], ['bi-cash-coin', 'Keep your full fees', 'We do not take a commission from what a family pays you.']] as [$icon, $h, $p])
        <div class="col-md-4"><div class="card card-hth p-4 h-100"><span class="icon-disc mb-2"><i class="bi {{ $icon }}"></i></span><h2 class="h6 fw-bold">{{ $h }}</h2><p class="text-muted mb-0">{{ $p }}</p></div></div>
    @endforeach
</div>
<section class="lp-section">
    <h2 class="lp-title">Tutor stories</h2>
    <p class="text-muted">Sample entries. Replace with real, approved feedback in <code>config/testimonials.php</code> before launch.</p>
    <div class="row g-4">@foreach(config('testimonials') as $s)<div class="col-md-6">@include('partials.testimonial')</div>@endforeach</div>
</section>
<section class="lp-section pt-0 mx-auto" style="max-width:860px">
    <h2 class="lp-title text-center mb-4">Frequently asked questions</h2>
    @include('partials.faq', ['items' => [
        ['How do I register as a tutor?', 'Open Tutor Section, fill in the four steps and upload your documents. You can sign in as soon as you finish.'],
        ['Which documents do I need?', 'A photo, an identity proof, an address proof and your qualification certificate. An experience certificate is optional.'],
        ['How do I get students?', 'Choose your classes and subjects in Settings, then open Enquiries. With an active plan you can view a student’s phone number.'],
        ['Does it cost money to register?', 'Registration is free. You need a paid plan to open student contacts.'],
        ['When does my plan start?', 'After our team approves your payment. The Invoices page shows the status.'],
        ['Do you take a commission?', 'No. The family pays you directly.'],
        ['Can I teach online?', 'Yes. Set your teaching mode to Onsite, Online or Hybrid.'],
        ['How many tutors can contact one student?', 'Each enquiry closes after '.\App\Models\Enquiry::MAX_VIEWS.' tutors have opened it.'],
        ['I am a parent. How do I find a tutor?', 'Use Post Requirement to describe what you need, or search the tutor list and use Contact Tutor.'],
        ['I forgot my password. What should I do?', 'Use Forgot Password on the login page and we will email you a reset link.'],
    ]])
    <div class="text-center mt-4"><a href="{{ route('contact') }}" class="btn btn-hth m-1">Contact Support</a><a href="{{ route('forms') }}" class="btn btn-outline-success m-1">Request a Tutor</a></div>
</section>
@endsection
