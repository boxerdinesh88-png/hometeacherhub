@extends('layouts.app')
@section('title', 'Course Registration')
@section('content')
<style>
    .pill { background: #fff; border-radius: 12px; padding: 14px; display: flex; gap: 10px; align-items: center; box-shadow: 0 4px 14px rgba(7,59,51,.06); }
    .pill i { color: #12705f; font-size: 1.2rem; }
    .step-dot { width: 32px; height: 32px; border-radius: 50%; background: #dfe7e5; color: #0b2e27; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; }
    .active .step-dot, .done .step-dot { background: #0f7a67; color: #fff; }
    .subject-pick { border: 1px solid #cfe3dd; border-radius: 10px; padding: 10px 12px; display: flex; gap: 10px; height: 100%; }
    .subject-pick:has(:checked) { border-color: #0f7a67; background: #e9f6f2; }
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
        <div class="d-flex justify-content-between my-4 text-center small" id="steps">
            @foreach(['Course Category', 'Class Selection', 'Subjects', 'Personal Details'] as $i => $step)
                <div class="flex-fill"><span class="step-dot">{{ $i + 1 }}</span><div class="mt-1 text-muted">{{ $step }}</div></div>
            @endforeach
        </div>

        <form method="post" action="{{ route('forms.store') }}" id="enquiry">
            @csrf
            <noscript><p class="alert alert-warning">Please turn on JavaScript to use this form, or write to us through the Contact page.</p></noscript>
            <fieldset hidden>
                <label class="form-label" for="category">Select Course Category</label>
                <select id="category" class="form-select" required><option value="">Select a category</option>
                    @foreach(array_keys($groups) as $g)<option>{{ $g }}</option>@endforeach</select>
            </fieldset>
            <fieldset hidden>
                <label class="form-label" for="grade">Select Class</label>
                <select id="grade" name="grade" class="form-select" required></select>
            </fieldset>
            <fieldset hidden>
                <legend class="form-label fs-6">Select Subjects <small class="text-muted">(up to 10)</small></legend>
                <div class="row g-2" id="subjects"></div>
                <div class="text-danger small mt-2" role="alert" id="subject-error"></div>
            </fieldset>
            <fieldset hidden>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label" for="student_name">Full Name</label>
                        <input id="student_name" name="student_name" value="{{ old('student_name') }}" class="form-control" maxlength="120" autocomplete="name" required></div>
                    <div class="col-md-6"><label class="form-label" for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" class="form-control" maxlength="20" autocomplete="tel" required></div>
                    <div class="col-md-6"><label class="form-label" for="email">Email Address (optional)</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" autocomplete="email"></div>
                    <div class="col-md-6"><label class="form-label" for="location">Area and City</label>
                        <input id="location" name="location" value="{{ old('location') }}" class="form-control" maxlength="255" placeholder="e.g. Saket, Delhi">
                        <div class="form-text">Shown publicly. Do not write your full address.</div></div>
                    <div class="col-md-6"><label class="form-label" for="teaching_mode">Teaching Mode</label>
                        <select id="teaching_mode" name="teaching_mode" class="form-select">@foreach(['Online', 'Offline', 'Teacher Place', 'Institute'] as $m)<option @selected(old('teaching_mode') === $m)>{{ $m }}</option>@endforeach</select></div>
                    <div class="col-md-6"><label class="form-label" for="gender_required">Preferred Tutor</label>
                        <select id="gender_required" name="gender_required" class="form-select">@foreach(['Any', 'Male', 'Female'] as $g)<option @selected(old('gender_required') === $g)>{{ $g }}</option>@endforeach</select></div>
                    <div class="col-md-6"><label class="form-label" for="budget">Monthly Budget (₹)</label>
                        <input id="budget" name="budget" value="{{ old('budget') }}" class="form-control" maxlength="60" placeholder="e.g. 4000-5000"></div>
                    <div class="col-md-6"><label class="form-label" for="sessions">Classes per Month</label>
                        <input type="number" id="sessions" name="sessions_per_month" value="{{ old('sessions_per_month') }}" min="0" max="60" class="form-control"></div>
                    <div class="col-12"><label class="form-label" for="requirements">Requirements</label>
                        <textarea id="requirements" name="requirements" rows="3" maxlength="2000" class="form-control">{{ old('requirements') }}</textarea></div>
                </div>
            </fieldset>
            <div class="d-flex justify-content-between mt-4">
                <button type="button" class="btn btn-outline-secondary" id="prev"><i class="bi bi-chevron-left me-1"></i>Previous</button>
                <button type="button" class="btn btn-hth" id="next">Next<i class="bi bi-chevron-right ms-1"></i></button>
                <button class="btn btn-hth" id="done">Complete Registration<i class="bi bi-check-circle ms-1"></i></button>
            </div>
        </form>
        <a href="{{ route('home') }}" class="small text-muted text-center mt-4"><i class="bi bi-x-lg me-1"></i>Cancel &amp; Go Home</a>
    </div>
</section>
<script>
(function () {
    var groups = @json($groups), oldGrade = @json(old('grade')), oldSubjects = [].concat(@json(old('subjects', [])));
    var $ = function (id) { return document.getElementById(id); };
    var form = $('enquiry'), panes = form.querySelectorAll('fieldset'), dots = $('steps').children, now = 0;

    function fillClasses() {
        $('grade').replaceChildren(new Option('Select a class', ''));
        Object.keys(groups[$('category').value] || {}).forEach(function (c) { $('grade').add(new Option(/^[IVX]+$/.test(c) ? 'Class ' + c : c, c)); });
        fillSubjects();
    }
    function fillSubjects() {
        $('subjects').replaceChildren();
        ((groups[$('category').value] || {})[$('grade').value] || []).forEach(function (name) {
            var col = document.createElement('div'), label = document.createElement('label'), box = document.createElement('input');
            col.className = 'col-sm-6'; label.className = 'subject-pick';
            box.type = 'checkbox'; box.name = 'subjects[]'; box.value = name; box.checked = oldSubjects.indexOf(name) > -1;
            label.append(box, name); col.append(label); $('subjects').append(col);
        });
    }
    function show(i) {
        now = i;
        panes.forEach(function (p, k) { p.hidden = k !== i; });
        Array.prototype.forEach.call(dots, function (d, k) { d.classList.toggle('active', k === i); d.classList.toggle('done', k < i); });
        $('prev').classList.toggle('invisible', i === 0); $('next').hidden = i === 3; $('done').hidden = i !== 3;
    }
    function next() {
        var bad = panes[now].querySelector('select:invalid, input:invalid');
        if (bad) return bad.reportValidity();
        if (now === 2) {
            var n = $('subjects').querySelectorAll(':checked').length;
            $('subject-error').textContent = n < 1 ? 'Please select at least one subject.' : n > 10 ? 'Please select up to 10 subjects.' : '';
            if (n < 1 || n > 10) return;
        }
        show(now + 1);
    }
    $('category').addEventListener('change', fillClasses);
    $('grade').addEventListener('change', fillSubjects);
    $('next').addEventListener('click', next);
    $('prev').addEventListener('click', function () { show(now - 1); });
    form.addEventListener('keydown', function (e) { if (e.key === 'Enter' && now < 3 && e.target.tagName !== 'BUTTON') { e.preventDefault(); next(); } });

    // After a failed submit, bring back the choices and open the last step.
    Object.keys(groups).forEach(function (g) { if (oldGrade && groups[g][oldGrade]) $('category').value = g; });
    fillClasses();
    if ($('category').value) { $('grade').value = oldGrade; fillSubjects(); show(oldSubjects.length ? 3 : 2); } else show(0);
})();
</script>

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
        @include('partials.faq', ['items' => [
                ['How do I register for classes?', 'Fill out the registration form with your class, subject and contact details. Once submitted, our team matches you with suitable tutors.'],
                ['Are tutors verified?', 'Tutors upload identity, address and qualification documents when they register. Please also meet the tutor and check their details yourself.'],
                ['Can I choose online or home tuition?', 'Yes. Pick Online, Offline, Teacher Place or Institute in the form, and we will look for tutors who offer that mode.'],
                ['How quickly will I get a tutor?', 'Most enquiries receive tutor options within a few working days, depending on subject and location.'],
        ]])
    </div>
</section>

@endsection
