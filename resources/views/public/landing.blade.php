@extends('layouts.app')
@section('title', 'Home Teachers Hub: Home Tutors and Online Teachers')
@section('hero')
<style>
    .lp-hero { position: relative; background: linear-gradient(160deg, #04352d, #0f6b5a); color: #fff; padding: 84px 16px; text-align: center; overflow: hidden; }
    .lp-hero > .container { position: relative; }
    .lp-learn { color: #7be0c4; background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 200 14' preserveAspectRatio='none'%3E%3Cpath d='M3 11Q90 0 197 7' stroke='%23fcd34d' stroke-width='5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E") bottom/100% 14px no-repeat; padding-bottom: 12px; }
    .slider { display: flex; gap: 24px; overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: none; padding: 4px 4px 16px; }
    .slider > * { flex: 0 0 min(340px, 88%); scroll-snap-align: start; }
    @media (prefers-reduced-motion: no-preference) { .slider { scroll-behavior: smooth; } }
</style>
<section class="lp-hero">
    @include('partials.hero-bg')
    <div class="container">
        <h1 class="display-3 fw-bold"><span class="lp-learn">Learn</span> And Grow<br>Inspire and Teach</h1>
        <p class="lead mx-auto mt-4" style="max-width:640px">Find a home tutor or an online teacher who fits your subject, your pace and your timetable.</p>
        <div class="d-flex gap-2 justify-content-center flex-wrap mt-4">
            <a href="{{ route('teachers.search') }}" class="btn btn-light rounded-pill px-4"><i class="bi bi-search me-1"></i>Search Teachers</a>
            <a href="{{ route('students') }}" class="btn btn-outline-light rounded-pill px-4"><i class="bi bi-people me-1"></i>Search Students</a>
            <a href="{{ route('forms') }}" class="btn btn-outline-light rounded-pill px-4"><i class="bi bi-journal-text me-1"></i>Post Requirement</a>
            <a href="{{ route('tutor.register') }}" class="btn btn-outline-light rounded-pill px-4"><i class="bi bi-easel me-1"></i>Register as Tutor</a>
        </div>
    </div>
</section>
<section style="background:#052f29" class="text-white py-4">
    <div class="container"><div class="row g-3 text-center">
        @foreach([['bi-people', '40K+', 'Students'], ['bi-bookmark-check', '35K+', 'Enquiries Saved'], ['bi-mortarboard', '57K+', 'Experienced Teachers']] as [$icon, $n, $label])
            <div class="col-4"><i class="bi {{ $icon }} fs-2" style="color:#7be0c4"></i><div class="h3 mb-0">{{ $n }}</div><small>{{ $label }}</small></div>
        @endforeach
    </div></div>
</section>
@endsection
@section('content')
@include('partials.needs')

{{-- Why choose --}}
<section class="lp-section">
    <div class="text-center mb-5">
        <h2 class="lp-title">Why Choose <span>HomeTeacherHub?</span></h2>
        <p class="text-muted mx-auto" style="max-width:640px">Trusted by thousands of families across India to find the right home tutor, quickly and safely.</p>
    </div>
    <div class="row g-4">
        @foreach([
            ['bi-person-lines-fill', 'Personalized Learning', 'Lessons are tailored to each student’s pace, level and goals, so every child gets the attention they need.'],
            ['bi-award', 'Expert Tutors', 'Compare qualifications, experience and fees before you choose. Tutors upload identity and qualification documents when they register.'],
            ['bi-calendar-week', 'Flexible Scheduling', 'Choose the days and times that suit your family, from weekday evenings to weekend classes.'],
            ['bi-collection', 'Comprehensive Subjects', 'From nursery to competitive exams, find tutors for school subjects, languages and skills.'],
            ['bi-trophy', 'Proven Results', 'Students improve their marks and confidence with consistent, structured home tuition.'],
            ['bi-lightbulb', 'Smart Learning', 'Track progress with regular feedback between parents, students and tutors.'],
        ] as [$icon, $title, $text])
            <div class="col-md-6">
                <div class="d-flex gap-3 card card-hth flex-row p-4 h-100">
                    <span class="icon-disc"><i class="bi {{ $icon }}"></i></span>
                    <div><h6 class="fw-bold mb-1">{{ $title }}</h6><p class="text-muted small mb-0">{{ $text }}</p></div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="text-center mt-5"><a href="{{ route('forms') }}" class="btn btn-hth">Start Learning Now</a></div>
</section>

{{-- Recent enquiries --}}
<section class="lp-section">
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-4">
        <div><div class="lp-kicker">Student Leads</div><h2 class="lp-title mb-0">Recent Enquiries</h2></div>
        <a href="{{ route('students') }}" class="btn btn-hth btn-sm">View All Enquiries</a>
    </div>
    @if($recent->isEmpty())
        <p class="text-muted">No open enquiries right now. <a href="{{ route('forms') }}">Post your requirement</a>.</p>
    @else
        <div class="slider" id="enquiries" tabindex="0" aria-label="Recent enquiries">@foreach($recent as $e)<div>@include('partials.enquiry-card')</div>@endforeach</div>
        @include('partials.slider-buttons', ['target' => 'enquiries', 'count' => $recent->count()])
    @endif
</section>

{{-- Achievements --}}
<section class="lp-section">
    <div class="card card-hth p-4 p-lg-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-5">
                @include('partials.hero-svg')
            </div>
            <div class="col-lg-7">
                <div class="lp-kicker">Achievements</div>
                <h2 class="lp-title">Our Best Achievements</h2>
                <p class="text-muted">Our progress shows how HomeTeacherHub helps students build strong learning habits, improve their marks, and grow in confidence.</p>
                @foreach([
                    ['bi-speedometer', 'Learning at Your Own Pace', 'Lessons adapt to each student, so progress is steady and stress-free.'],
                    ['bi-check2-circle', 'Successful Exam Results', 'Regular home tuition has helped students move up a grade in school tests.'],
                    ['bi-chat-square-heart', 'Positive Feedback', 'Parents and teachers share feedback every month to keep learning on track.'],
                    ['bi-graph-up-arrow', 'Improved Academic Performance', 'Clear goals and regular practice build lasting academic skills.'],
                ] as [$icon, $title, $text])
                    <div class="d-flex gap-3 mb-3">
                        <i class="bi {{ $icon }} fs-4 text-success"></i>
                        <div><strong>{{ $title }}</strong><div class="small text-muted">{{ $text }}</div></div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="row g-3 text-center mt-3">
            <div class="col-md-4"><div class="card p-3 border-0 bg-light"><i class="bi bi-people text-success fs-2"></i><h3 class="text-success mb-0">40,000+</h3><small class="text-muted">Students</small></div></div>
            <div class="col-md-4"><div class="card p-3 border-0 bg-light"><i class="bi bi-bookmark-check text-success fs-2"></i><h3 class="text-success mb-0">35,000+</h3><small class="text-muted">Enquiries Saved</small></div></div>
            <div class="col-md-4"><div class="card p-3 border-0 bg-light"><i class="bi bi-mortarboard text-success fs-2"></i><h3 class="text-success mb-0">57,000+</h3><small class="text-muted">Experienced Teachers</small></div></div>
        </div>
    </div>
</section>

{{-- SEO content --}}
<section class="lp-section">
    <h3 class="lp-title">Private Tutoring Services in Delhi</h3>
    <p class="text-muted">Find private tutors in Delhi for school subjects, competitive exams and languages. Teachers come to your home or teach online, with flexible timings and clear monthly fees.</p>
    <h3 class="lp-title mt-4">One-on-One Learning Support in Mumbai</h3>
    <p class="text-muted">Mumbai families can book one-on-one home tuition for every class level. Tutors focus on the student’s weak areas and share progress reports with parents.</p>
    <h3 class="lp-title mt-4">Top-Rated Home Tutoring Network</h3>
    <p class="text-muted">HomeTeacherHub connects students with experienced tutors across major cities, so you can compare profiles, qualifications and rates before you choose.</p>
    <h3 class="lp-title mt-4">Advantages of Hiring a Private Tutor</h3>
    <ul class="text-muted">
        <li>Lessons are designed around your child’s needs.</li>
        <li>Learning happens in a comfortable, familiar environment.</li>
        <li>Flexible timings fit school and extra-curricular activities.</li>
    </ul>
    <h3 class="lp-title mt-4">Home Tutoring vs Coaching Centres</h3>
    <ul class="text-muted">
        <li><strong>Personalized attention:</strong> one teacher focuses only on your child.</li>
        <li><strong>Comfort:</strong> no travel time and a calm place to study.</li>
        <li><strong>Flexibility:</strong> reschedule lessons around family plans.</li>
    </ul>
    <div class="text-center mt-4"><a href="{{ route('forms') }}" class="btn btn-hth">Find Tutors Near Me</a></div>
</section>

{{-- Testimonials --}}
<section class="lp-section">
    <div class="text-center mb-4">
        <h2 class="lp-title">Testimonial: What our <span>Teachers Say</span></h2>
    </div>
    <div class="row g-4 align-items-center">
        <div class="col-lg-6">
            <div class="slider" id="stories" tabindex="0" aria-label="Tutor testimonials">@foreach(config('testimonials') as $s)<div style="flex-basis:100%">@include('partials.testimonial')</div>@endforeach</div>
            @include('partials.slider-buttons', ['target' => 'stories', 'count' => count(config('testimonials'))])
            <small class="text-muted"><em>Sample entries. Replace with real teacher feedback before launch.</em></small>
        </div>
        <div class="col-lg-6">
            <h4 class="lp-title">Why tutors choose HomeTeacherHub</h4>
            <ul class="list-unstyled">
                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Enquiries matched to your classes and subjects</li>
                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Flexible plans with credits you control</li>
                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Simple profile and invoice tracking</li>
            </ul>
            <a href="{{ route('tutor.register') }}" class="btn btn-hth">Become a Tutor</a>
        </div>
    </div>
</section>

{{-- Cities --}}
<section class="lp-section">
    <div class="text-center mb-4">
        <h2 class="lp-title">Find Tutors in Your <span>City</span></h2>
    </div>
    <div class="row g-4">
        @foreach(config('cities') as $city => [$bg, $place, $photo])
            <div class="col-sm-6 col-lg-3">
                <div class="card card-hth h-100">
                    <div class="position-relative overflow-hidden" style="border-radius:16px 16px 0 0">
                        {{-- The drawing stays behind the photo and shows if the photo cannot load. --}}
                        @include('partials.city-svg')
                        <img src="{{ $photo }}" alt="{{ $place }}, {{ $city }}" loading="lazy" onerror="this.remove()"
                            class="position-absolute top-0 start-0 w-100 h-100" style="object-fit:cover;object-position:50% 8%">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h3 class="h6 fw-bold">{{ $city }}</h3>
                        <p class="small text-muted">Home tutors for school, college and exam preparation.</p>
                        <a href="{{ route('teachers.search', ['q' => $city]) }}" class="btn btn-hth btn-sm mt-auto">Find Tutors in {{ $city }}</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <details class="small text-muted mt-3">
        <summary>Photo credits</summary>
        <p class="mt-2 mb-0">Photos from Wikimedia Commons, cropped to fit.
            @foreach(config('cities') as $city => [, $place, , $file, $by, [$licence, $licenceUrl]])
                <a class="text-reset" href="https://commons.wikimedia.org/wiki/File:{{ $file }}" target="_blank" rel="noopener">{{ $place }}</a> by {{ $by }}
                (@if($licenceUrl)<a class="text-reset" href="{{ $licenceUrl }}" target="_blank" rel="noopener">{{ $licence }}</a>@else{{ $licence }}@endif){{ $loop->last ? '.' : ',' }}
            @endforeach
        </p>
    </details>
</section>

@endsection
