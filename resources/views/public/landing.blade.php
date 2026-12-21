@extends('layouts.app')
@section('title', 'Home Teachers Hub')
@section('content')
<style>
    .lp-kicker { font-size: .78rem; letter-spacing: .12em; text-transform: uppercase; color: #1a8a74; font-weight: 700; }
    .lp-title { font-weight: 700; color: #0b2e27; }
    .lp-title span { color: #1a8a74; }
    .lp-section { padding: 56px 0; }
    .lp-stat { background: rgba(255,255,255,.08); border-radius: 14px; padding: 20px; color: #fff; }
    .lp-stat i { font-size: 2rem; color: #7be0c4; }
    .lp-stat h3 { color: #fff; margin: 6px 0 0; }
    .subject-tile { background: #fff; border-radius: 12px; padding: 18px 8px; text-align: center; box-shadow: 0 4px 14px rgba(7,59,51,.06); height: 100%; color: #0b2e27; text-decoration: none; display: block; }
    .subject-tile:hover { color: #1a8a74; }
    .subject-tile i { font-size: 1.6rem; color: #1a8a74; display: block; margin-bottom: 6px; }
    .lp-feature i { font-size: 1.6rem; color: #1a8a74; }
    .city-banner { height: 110px; border-radius: 12px 12px 0 0; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 2.2rem; }
    .lp-footer { background: #052f29; color: #cfe9e3; border-radius: 16px; padding: 48px 32px; }
    .lp-footer a { color: #cfe9e3; text-decoration: none; display: block; margin-bottom: 6px; }
    .lp-footer a:hover { color: #fff; }
</style>

{{-- Hero --}}
<section class="hero text-center">
    <h1 class="display-5 fw-bold">Learn <span style="color:#7be0c4">And Grow</span><br>Inspire and Teach</h1>
    <p class="lead mx-auto" style="max-width:680px">Take an online course to improve your skills in a different way. Set your own study time according to your learning speed.</p>
    <div class="d-flex gap-2 justify-content-center flex-wrap mt-4">
        <a href="{{ route('teachers.search') }}" class="btn btn-light"><i class="bi bi-search me-1"></i>Find Teachers</a>
        <a href="{{ route('forms') }}" class="btn btn-outline-light"><i class="bi bi-people me-1"></i>Find Students</a>
        <a href="{{ route('teachers.search') }}" class="btn btn-outline-light"><i class="bi bi-journal-text me-1"></i>Classes</a>
        <a href="{{ route('tutor.register') }}" class="btn btn-outline-light"><i class="bi bi-easel me-1"></i>Tutor</a>
    </div>
    <div class="row g-3 mt-4 justify-content-center">
        <div class="col-md-4"><div class="lp-stat"><i class="bi bi-people"></i><h3>40K+</h3>Students</div></div>
        <div class="col-md-4"><div class="lp-stat"><i class="bi bi-bookmark-check"></i><h3>35K+</h3>Enquiries Saved</div></div>
        <div class="col-md-4"><div class="lp-stat"><i class="bi bi-mortarboard"></i><h3>57K+</h3>Experienced Teachers</div></div>
    </div>
</section>

{{-- Subjects --}}
<section class="lp-section text-center">
    <h2 class="lp-title mb-4">Tutors According to <span>your needs</span></h2>
    <div class="btn-group mb-4">
        <a href="{{ route('forms') }}" class="btn btn-hth">Subjects</a>
        <a href="{{ route('forms') }}" class="btn btn-outline-secondary">Classes</a>
    </div>
    @php
        $subjects = [
            ['Mathematics', 'bi-calculator'], ['Biology', 'bi-flower1'], ['Physics', 'bi-lightning'], ['Chemistry', 'bi-droplet-half'],
            ['English', 'bi-translate'], ['Hindi', 'bi-book'], ['Accounts', 'bi-journal-check'], ['Economics', 'bi-graph-up'],
            ['Geography', 'bi-globe'], ['History', 'bi-clock-history'], ['Computer Science', 'bi-pc-display'], ['Music', 'bi-music-note-beamed'],
            ['Art & Drawing', 'bi-brush'], ['Statistics', 'bi-bar-chart'], ['Commerce', 'bi-cash-coin'], ['Social Studies', 'bi-bank'],
        ];
    @endphp
    <div class="row row-cols-2 row-cols-md-4 row-cols-lg-8 g-3 mb-4">
        @foreach($subjects as [$name, $icon])
            <div class="col"><a href="{{ route('teachers.search', ['subject' => $name]) }}" class="subject-tile"><i class="bi {{ $icon }}"></i><small>{{ $name }}</small></a></div>
        @endforeach
    </div>
    <div class="d-flex gap-2 justify-content-center flex-wrap">
        <a href="{{ route('teachers.search', ['class' => 'Nursery']) }}" class="btn btn-hth btn-sm">Nursery and Pre-School</a>
        <a href="{{ route('forms') }}" class="btn btn-outline-secondary btn-sm">Home Tuition</a>
        <a href="{{ route('forms') }}" class="btn btn-outline-secondary btn-sm">Online Tuition</a>
        <a href="{{ route('tutor.register') }}" class="btn btn-outline-secondary btn-sm">Become a Tutor</a>
    </div>
</section>

{{-- Why choose --}}
<section class="lp-section">
    <div class="text-center mb-5">
        <h2 class="lp-title">Why Choose <span>HomeTeacherHub?</span></h2>
        <p class="text-muted mx-auto" style="max-width:640px">Trusted by thousands of families across India to find the right home tutor, quickly and safely.</p>
    </div>
    <div class="row g-4">
        @foreach([
            ['bi-person-lines-fill', 'Personalized Learning', 'Lessons are tailored to each student’s pace, level and goals, so every child gets the attention they need.'],
            ['bi-award', 'Expert Tutors', 'Every teacher is reviewed for qualifications and experience before they can take on students.'],
            ['bi-calendar-week', 'Flexible Scheduling', 'Choose the days and times that suit your family, from weekday evenings to weekend classes.'],
            ['bi-collection', 'Comprehensive Subjects', 'From nursery to competitive exams, find tutors for school subjects, languages and skills.'],
            ['bi-trophy', 'Proven Results', 'Students improve their marks and confidence with consistent, structured home tuition.'],
            ['bi-lightbulb', 'Smart Learning', 'Track progress with regular feedback between parents, students and tutors.'],
        ] as [$icon, $title, $text])
            <div class="col-md-6">
                <div class="d-flex gap-3 lp-feature">
                    <i class="bi {{ $icon }}"></i>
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
        <div>
            <div class="lp-kicker">Latest Enquiries</div>
            <h2 class="lp-title mb-0">Recent Enquiries</h2>
        </div>
        <a href="{{ route('login') }}" class="btn btn-hth btn-sm">View All Enquiries</a>
    </div>
    <div class="row g-4">
        @forelse($recent as $e)
            <div class="col-md-6 col-lg-4">
                <div class="card card-hth h-100 p-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="badge bg-success">Open</span>
                        <small class="text-muted">#{{ $e->id }}</small>
                    </div>
                    <h6 class="fw-bold">Tutor needed: {{ $e->subjects }}</h6>
                    <ul class="list-unstyled small mb-3">
                        <li><i class="bi bi-mortarboard me-2 text-success"></i>Class {{ $e->grade }}</li>
                        <li><i class="bi bi-geo-alt me-2 text-success"></i>{{ $e->location ?: 'Location shared on request' }}</li>
                        <li><i class="bi bi-cash me-2 text-success"></i>Fees: {{ $e->budget ?: 'Negotiable' }}</li>
                        <li><i class="bi bi-laptop me-2 text-success"></i>{{ $e->teaching_mode }}</li>
                    </ul>
                    <a href="{{ route('login') }}" class="btn btn-hth btn-sm mt-auto">View Contact</a>
                </div>
            </div>
        @empty
            <div class="col-12 text-muted">No open enquiries right now. <a href="{{ route('forms') }}">Post your requirement</a>.</div>
        @endforelse
    </div>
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
    <p class="text-muted">Find private tutors in Delhi for school subjects, competitive exams and languages. Our verified teachers come to your home or teach online, with flexible timings and clear monthly fees.</p>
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
            <div class="card card-hth p-4">
                <i class="bi bi-quote fs-1 text-success"></i>
                <p class="text-muted">Joining HomeTeacherHub gave me steady students and a clear monthly income. The platform handles enquiries, so I can focus on teaching.</p>
                <small class="text-muted"><em>Sample testimonial. Replace with real teacher feedback before launch.</em></small>
            </div>
        </div>
        <div class="col-lg-6">
            <h4 class="lp-title">Why tutors choose HomeTeacherHub</h4>
            <ul class="list-unstyled">
                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Verified enquiries from families near you</li>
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
        @foreach([
            ['Delhi', 'linear-gradient(135deg,#0f6b5a,#1a8a74)'],
            ['Mumbai', 'linear-gradient(135deg,#1e3a8a,#3b82f6)'],
            ['Bangalore', 'linear-gradient(135deg,#7c2d12,#ea580c)'],
            ['Chennai', 'linear-gradient(135deg,#4c1d95,#8b5cf6)'],
            ['Kolkata', 'linear-gradient(135deg,#831843,#db2777)'],
            ['Hyderabad', 'linear-gradient(135deg,#134e4a,#14b8a6)'],
            ['Pune', 'linear-gradient(135deg,#713f12,#ca8a04)'],
            ['Ahmedabad', 'linear-gradient(135deg,#1f2937,#4b5563)'],
        ] as [$city, $bg])
            <div class="col-sm-6 col-lg-3">
                <div class="card card-hth h-100">
                    <div class="city-banner" style="background: {{ $bg }}"><i class="bi bi-geo-alt-fill"></i></div>
                    <div class="card-body">
                        <h6 class="fw-bold">{{ $city }}</h6>
                        <p class="small text-muted">Home tutors for school, college and exam preparation.</p>
                        <a href="{{ route('forms') }}" class="btn btn-hth btn-sm w-100">Find Tutors in {{ $city }}</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

@include('partials.public-footer')
@endsection
