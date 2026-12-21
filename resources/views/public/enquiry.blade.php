@extends('layouts.app')
@section('title', 'Course Registration')
@section('content')
<style>
    .lp-kicker { font-size: .78rem; letter-spacing: .12em; text-transform: uppercase; color: #1a8a74; font-weight: 700; }
    .lp-title { font-weight: 700; color: #0b2e27; }
    .lp-title span { color: #1a8a74; }
    .lp-section { padding: 48px 0; }
    .pill { background: #fff; border-radius: 12px; padding: 14px; display: flex; gap: 10px; align-items: center; box-shadow: 0 4px 14px rgba(7,59,51,.06); }
    .pill i { color: #1a8a74; font-size: 1.2rem; }
    .lp-footer { background: #052f29; color: #cfe9e3; border-radius: 16px; padding: 48px 32px; }
    .lp-footer a { color: #cfe9e3; text-decoration: none; display: block; margin-bottom: 6px; }
    .lp-footer a:hover { color: #fff; }
    .step-dot { width: 28px; height: 28px; border-radius: 50%; background: #d1ebe4; color: #0b2e27; display: inline-flex; align-items: center; justify-content: center; font-size: .8rem; font-weight: 700; }
    .step-dot.active { background: #1a8a74; color: #fff; }
</style>

{{-- Header --}}
<section class="lp-section">
    <div class="row g-4 align-items-start">
        <div class="col-lg-6">
            <div class="lp-kicker">Course Registration</div>
            <h1 class="lp-title display-6">Start Your Learning Journey <span>Today</span></h1>
            <p class="text-muted">Register to connect with expert tutors and begin personalized learning.</p>
            <div class="row g-3 mt-2">
                <div class="col-sm-6"><div class="pill"><i class="bi bi-person-check"></i><span class="small">1-to-1 Expert Tutors</span></div></div>
                <div class="col-sm-6"><div class="pill"><i class="bi bi-patch-check"></i><span class="small">CBSE, ICSE &amp; State Boards</span></div></div>
                <div class="col-sm-6"><div class="pill"><i class="bi bi-house-door"></i><span class="small">Home Tuition &amp; Online Classes</span></div></div>
                <div class="col-sm-6"><div class="pill"><i class="bi bi-trophy"></i><span class="small">57,000+ Experienced Teachers</span></div></div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card card-hth p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-stars text-success me-1"></i>Personalized Tuition Support</h5>
                <div class="row g-3">
                    <div class="col-6"><div class="card p-3 border-0 bg-light h-100"><i class="bi bi-people text-success"></i><h4 class="mb-0 mt-2">40,000+</h4><small class="text-muted">Students</small></div></div>
                    <div class="col-6"><div class="card p-3 border-0 bg-light h-100"><i class="bi bi-bookmark-check text-success"></i><h4 class="mb-0 mt-2">35,000+</h4><small class="text-muted">Enquiries Saved</small></div></div>
                    <div class="col-6"><div class="card p-3 border-0 bg-light h-100"><i class="bi bi-mortarboard text-success"></i><h4 class="mb-0 mt-2">57,000+</h4><small class="text-muted">Experienced Teachers</small></div></div>
                    <div class="col-6"><div class="card p-3 h-100 text-white" style="background:#0f6b5a"><i class="bi bi-laptop"></i><h6 class="mt-2 mb-0">Online &amp; Offline</h6><small>Flexible, outcome-focused learning</small></div></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Registration form --}}
<section class="lp-section pt-0">
    <div class="card card-hth mx-auto p-4 p-lg-5" style="max-width:720px">
        <div class="d-flex align-items-center gap-3 mb-2">
            <i class="bi bi-mortarboard-fill fs-2 text-success"></i>
            <div>
                <h4 class="fw-bold mb-0">Course Registration</h4>
                <small class="text-muted">Complete all fields to enrol in your desired course</small>
            </div>
        </div>
        <div class="d-flex justify-content-between my-4 text-center small">
            @foreach(['Course Category', 'Class Selection', 'Subjects', 'Personal Details'] as $i => $step)
                <div class="flex-fill"><span class="step-dot {{ $i === 0 ? 'active' : '' }}">{{ $i + 1 }}</span><div class="mt-1 text-muted">{{ $step }}</div></div>
            @endforeach
        </div>

        @if(session('ok'))<div class="alert alert-success small">{{ session('ok') }}</div>@endif
        @if($errors->any())<div class="alert alert-danger small">Please check the highlighted fields and try again.</div>@endif

        <form method="post" action="{{ route('forms.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Student / Parent Name</label>
                    <input name="student_name" value="{{ old('student_name') }}" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label">Phone Number</label>
                    <input name="phone" value="{{ old('phone') }}" class="form-control" required></div>
                <div class="col-md-4"><label class="form-label">Teacher Gender</label>
                    <select name="gender_required" class="form-select"><option>Any</option><option>Male</option><option>Female</option></select></div>
                <div class="col-md-4"><label class="form-label">Teaching Mode</label>
                    <select name="teaching_mode" class="form-select"><option>Online</option><option>Offline</option><option>Teacher Place</option><option>Institute</option></select></div>
                <div class="col-md-4"><label class="form-label">Class</label>
                    <input name="grade" value="{{ old('grade') }}" class="form-control" placeholder="e.g. VII" required></div>
                <div class="col-md-6"><label class="form-label">Subjects</label>
                    <input name="subjects" value="{{ old('subjects', 'All Subjects') }}" class="form-control" required></div>
                <div class="col-md-3"><label class="form-label">Sessions per Month</label>
                    <input type="number" name="sessions_per_month" value="{{ old('sessions_per_month') }}" class="form-control"></div>
                <div class="col-md-3"><label class="form-label">Budget</label>
                    <input name="budget" value="{{ old('budget') }}" class="form-control" placeholder="e.g. 4000-5000"></div>
                <div class="col-md-6"><label class="form-label">Location</label>
                    <input name="location" value="{{ old('location') }}" class="form-control"></div>
                <div class="col-12"><label class="form-label">Requirements</label>
                    <textarea name="requirements" rows="3" class="form-control">{{ old('requirements') }}</textarea></div>
            </div>
            <div class="d-flex justify-content-between align-items-center mt-4">
                <a href="{{ route('home') }}" class="small text-muted text-decoration-none"><i class="bi bi-x-lg me-1"></i>Cancel &amp; Go Home</a>
                <button class="btn btn-hth">Submit <i class="bi bi-arrow-right ms-1"></i></button>
            </div>
        </form>
    </div>
</section>

{{-- How it works --}}
<section class="lp-section">
    <div class="lp-kicker">How it works</div>
    <h2 class="lp-title mb-4">A simple path from enquiry to learning</h2>
    <div class="row g-4">
        @foreach([
            ['bi-file-earmark-text', 'Submit your learning requirement', 'Share your class, subjects and preferred learning mode in the registration form.'],
            ['bi-stars', 'Get matched with expert tutors', 'We shortlist experienced tutors based on your subject, level and location.'],
            ['bi-chat-dots', 'Connect with tutors', 'Review suitable tutor options and connect with the right educator for your goals.'],
            ['bi-mortarboard', 'Start learning', 'Begin structured, personalized classes at home or online with confidence.'],
        ] as $i => [$icon, $title, $text])
            <div class="col-md-6 col-lg-3">
                <div class="card card-hth h-100 p-4">
                    <i class="bi {{ $icon }} fs-3 text-success"></i>
                    <small class="lp-kicker mt-3">Step {{ $i + 1 }}</small>
                    <h6 class="fw-bold mt-1">{{ $title }}</h6>
                    <p class="small text-muted mb-0">{{ $text }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- Why choose --}}
<section class="lp-section">
    <div class="lp-kicker">Why choose us</div>
    <h2 class="lp-title mb-4">Why Choose HomeTeacherHub</h2>
    <div class="row g-4">
        @foreach([
            ['bi-award', 'Expert Tutors', 'Experienced teachers for school boards, competitive exams and skill-based learning.'],
            ['bi-calendar-week', 'Flexible Timings', 'Choose class timings that work around school, college or professional schedules.'],
            ['bi-house-door', 'Home &amp; Online Classes', 'Learn in the format that fits you best, with structured support in both modes.'],
            ['bi-trophy', 'Proven Results', 'Thousands of successful tutor-student connections built on quality and trust.'],
        ] as [$icon, $title, $text])
            <div class="col-md-6 col-lg-3">
                <div class="card card-hth h-100 p-4">
                    <i class="bi {{ $icon }} fs-3 text-success"></i>
                    <h6 class="fw-bold mt-3">{!! $title !!}</h6>
                    <p class="small text-muted mb-0">{{ strip_tags($text) }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- Testimonials (sample placeholders, replace with real feedback before launch) --}}
<section class="lp-section">
    <div class="lp-kicker">Testimonials</div>
    <h2 class="lp-title mb-1">Student Success Stories</h2>
    <p class="text-muted small mb-4">Sample entries. Replace with real, approved feedback before launch.</p>
    <div class="row g-4">
        @foreach([
            ['Parent of a Class 9 student', 'Our child was struggling with Mathematics. After joining, the tutor explained concepts clearly and marks improved within a few months.'],
            ['Class 12 student', 'I was preparing for my Class 12 Physics exams and needed extra support. The tutor helped me solve difficult concepts step by step.'],
            ['Parent of a Class 7 student', 'Finding a reliable home tutor used to be difficult. The process was easy and the English tutor helped improve writing skills.'],
        ] as [$who, $quote])
            <div class="col-md-4">
                <div class="card card-hth h-100 p-4">
                    <i class="bi bi-quote fs-3 text-success"></i>
                    <p class="small text-muted">{{ $quote }}</p>
                    <small class="fw-bold mt-auto">{{ $who }}</small>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- Popular subjects --}}
<section class="lp-section">
    <div class="card card-hth p-4">
        <div class="lp-kicker">Popular subjects</div>
        <h4 class="lp-title mb-3">Find support across key subjects</h4>
        <div class="row row-cols-2 row-cols-md-6 g-3">
            @foreach([['Mathematics', 'bi-calculator'], ['Science', 'bi-flask'], ['English', 'bi-translate'], ['Physics', 'bi-lightning'], ['Chemistry', 'bi-droplet-half'], ['Accounts', 'bi-journal-check']] as [$name, $icon])
                <div class="col"><div class="pill justify-content-center"><i class="bi {{ $icon }}"></i><span class="small">{{ $name }}</span></div></div>
            @endforeach
        </div>
    </div>
</section>

{{-- Statistics --}}
<section class="lp-section">
    <div class="lp-kicker">Statistics</div>
    <h2 class="lp-title mb-4">Trusted by a growing learning community</h2>
    <div class="row g-4 text-center">
        <div class="col-md-4"><div class="card card-hth p-4"><i class="bi bi-people text-success fs-2"></i><h3 class="mb-0 mt-2">40,000+</h3><small class="text-muted">Students</small></div></div>
        <div class="col-md-4"><div class="card card-hth p-4"><i class="bi bi-bookmark-check text-success fs-2"></i><h3 class="mb-0 mt-2">35,000+</h3><small class="text-muted">Enquiries Saved</small></div></div>
        <div class="col-md-4"><div class="card card-hth p-4"><i class="bi bi-mortarboard text-success fs-2"></i><h3 class="mb-0 mt-2">57,000+</h3><small class="text-muted">Experienced Teachers</small></div></div>
    </div>
</section>

{{-- FAQ --}}
<section class="lp-section">
    <div class="card card-hth p-4 mx-auto" style="max-width:720px">
        <div class="lp-kicker">FAQ</div>
        <h4 class="lp-title mb-3">Frequently asked questions</h4>
        <div class="accordion" id="faq">
            @foreach([
                ['How do I register for classes?', 'Fill out the registration form with your class, subject and contact details. Once submitted, our team matches you with suitable tutors.'],
                ['Are tutors verified?', 'Tutors complete a profile review before they can accept students. Ask us for details about any specific tutor.'],
                ['Can I choose online or home tuition?', 'Yes. Pick Online, Offline, Teacher Place or Institute in the form, and we will look for tutors who offer that mode.'],
                ['How quickly will I get a tutor?', 'Most enquiries receive tutor options within a few working days, depending on subject and location.'],
            ] as $i => [$q, $a])
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button {{ $i ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}">{{ $q }}</button>
                    </h2>
                    <div id="faq{{ $i }}" class="accordion-collapse collapse {{ $i ? '' : 'show' }}" data-bs-parent="#faq">
                        <div class="accordion-body small text-muted">{{ $a }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@include('partials.public-footer')
@endsection
