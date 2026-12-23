@extends('layouts.app')
@section('title', 'About Us · Home Teachers Hub')
@section('hero')<header class="page-hero"><h1 class="display-5 fw-bold">About Us</h1><p class="lead mb-0">Bringing good teachers and willing learners together</p></header>@endsection
@section('content')
<div class="mx-auto py-4" style="max-width:860px">
    <p class="lead">HomeTeacherHub is a place where families find home tutors and online teachers, and where tutors find students near them.</p>
    <div class="row g-4 my-3 text-center">
        @foreach([['bi-people', '57,000+', 'Experienced Teachers'], ['bi-bookmark-check', '35,000+', 'Enquiries Saved'], ['bi-geo-alt', 'Home & Online', 'Classes the way you prefer']] as [$icon, $big, $small])
            <div class="col-md-4"><div class="card card-hth p-4 h-100"><i class="bi {{ $icon }} fs-1 text-success"></i><div class="h4 fw-bold mb-0">{{ $big }}</div><small class="text-muted">{{ $small }}</small></div></div>
        @endforeach
    </div>
    <h2 class="lp-title h3 mt-5">What we do</h2>
    <p>A parent posts a requirement with the class, subjects, area and budget. Tutors who teach those subjects see the enquiry and contact the family. Parents can also search the tutor list and choose someone themselves.</p>
    <p>The number of tutors who can open each enquiry is limited, so families are not flooded with calls and tutors get a fair chance.</p>
    <h2 class="lp-title h3 mt-5">What we care about</h2>
    <div class="row g-4">
        @foreach([
            ['bi-award', 'Quality Education', 'Clear teaching, regular practice and attention to each student.'],
            ['bi-person-workspace', 'Support for Educators', 'Steady enquiries, simple plans and no commission on a tutor’s fees.'],
            ['bi-shield-check', 'Privacy', 'Phone numbers stay hidden from the public pages.'],
            ['bi-lightbulb', 'Getting Better', 'We keep improving the service using what parents and tutors tell us.'],
        ] as [$icon, $h, $p])
            <div class="col-md-6"><div class="card card-hth p-4 h-100"><span class="icon-disc mb-2"><i class="bi {{ $icon }}"></i></span><h3 class="h6 fw-bold">{{ $h }}</h3><p class="text-muted mb-0">{{ $p }}</p></div></div>
        @endforeach
    </div>
    <div class="text-center mt-5"><h2 class="lp-title h3">Join our community</h2>
        <a href="{{ route('forms') }}" class="btn btn-hth m-1">Find a Tutor</a><a href="{{ route('tutor.register') }}" class="btn btn-outline-success m-1">Become a Tutor</a></div>
</div>
@endsection
