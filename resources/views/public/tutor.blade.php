@extends('layouts.app')
@section('title', 'Become a Tutor · Home Teachers Hub')
@section('description', 'Register as a home tutor or online teacher. Pick your classes and subjects and receive matching student enquiries.')
@section('content')
@php $done = session('registered'); @endphp
<style>
    body { background: #fff; }
    .perk { display: flex; gap: 16px; padding-bottom: 30px; position: relative; font-weight: 600; color: #37474f; }
    .perk .icon-disc { width: 52px; height: 52px; background: #e3f3ef; font-size: 1.4rem; }
    .perk + .perk::before { content: ""; position: absolute; left: 25px; top: -24px; height: 18px; border-left: 2px solid #cfe5df; }
    .perk span:last-child { padding-top: 8px; }
    .signup { border: 0; border-radius: 14px; box-shadow: 0 10px 34px rgba(7, 59, 51, .14); }
    .signup .form-control, .signup .form-select { padding: 11px 12px; border-radius: 8px; }
    .signup .form-control:focus, .signup .form-select:focus { border-color: #0f7a67; box-shadow: 0 0 0 .2rem rgba(15, 122, 103, .18); }
    .signup .form-check-input:checked { background-color: #0f7a67; border-color: #0f7a67; }
    .bad .form-control, .bad .form-select, .bad .form-check-input { border-color: #dc3545; }
    .steps { display: flex; justify-content: space-between; list-style: none; padding: 0; position: relative; }
    .steps::before { content: ""; position: absolute; left: 36px; right: 36px; top: 19px; border-top: 2px solid #dfe5e8; }
    .steps li { position: relative; background: #fff; padding: 0 8px; text-align: center; font-size: .82rem; color: #6b7c78; }
    .steps i { display: flex; width: 40px; height: 40px; margin: 0 auto 4px; border-radius: 50%; align-items: center; justify-content: center; background: #e5e7ea; color: #4b5b63; font-size: 1.1rem; }
    .steps .on { color: #0f7a67; } .steps .on i { background: #0f7a67; color: #fff; }
    .earn { background: #f5f9f8; border-radius: 14px; box-shadow: 0 2px 6px rgba(7, 59, 51, .1); }
    .join-icon { width: 52px; height: 52px; border: 1px solid #0f7a67; border-radius: 10px; color: #0f7a67; font-size: 1.5rem; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 10px; }
</style>

<div class="row g-4 g-lg-5 py-3">
    <div class="col-lg-4">
        @foreach(['bi-mortarboard' => 'Become a Teacher – HomeTeacherHub', 'bi-bookmark' => 'Share your Knowledge', 'bi-clock' => 'Work Part Time', 'bi-currency-rupee' => 'Earn Extra Income'] as $icon => $text)
            <div class="perk"><span class="icon-disc"><i class="bi {{ $icon }}"></i></span><span>{{ $text }}</span></div>
        @endforeach
    </div>
    <div class="col-lg-8" id="register">
        <div class="card signup p-4 p-lg-5">
            <div class="row g-2 mb-4">
                <div class="col-6"><a href="{{ route('login') }}" class="btn btn-light border w-100 py-3 h-100">Login to Your Profile</a></div>
                <div class="col-6"><span class="btn btn-hth w-100 py-3 h-100" style="cursor:default" aria-current="page">Register as a Tutor</span></div>
            </div>
            <ol class="steps mb-4" id="steps">
                @foreach(['bi-person' => 'Account', 'bi-book' => 'Details', 'bi-mortarboard' => 'Subjects', 'bi-check-circle' => 'Complete'] as $icon => $label)
                    <li class="{{ $done || $loop->first ? 'on' : '' }}"><i class="bi {{ $icon }}"></i>{{ $label }}</li>
                @endforeach
            </ol>

            @if($done)
                <div class="text-center py-4" role="status">
                    <i class="bi bi-check-circle-fill display-3 text-success"></i>
                    <h1 class="h3 fw-bold mt-3">Registration Successful!</h1>
                    <p class="text-muted">Your profile and documents are saved. Next, choose a plan to open student contacts.</p>
                    <a href="{{ route('teacher.dashboard') }}" class="btn btn-hth rounded-pill px-4">Go to Teacher Portal</a>
                </div>
            @else
            <form method="post" action="{{ route('tutor.store') }}" enctype="multipart/form-data" id="tutor-form" novalidate>
                @csrf
                <section data-step>
                    <h1 class="h3 fw-bold text-center mb-4">Create Your Tutor Account</h1>
                    <div class="row g-3">
                        @include('partials.field', ['name' => 'phone', 'label' => 'Phone Number', 'type' => 'tel', 'attrs' => 'pattern="[0-9]{10}" maxlength="10" inputmode="numeric" autocomplete="tel-national"', 'msg' => 'Phone number must be 10 digits'])
                        @include('partials.field', ['name' => 'email', 'label' => 'Email Address', 'type' => 'email', 'attrs' => 'maxlength="255" autocomplete="email"', 'msg' => 'Please enter a valid email address'])
                        @include('partials.field', ['name' => 'password', 'label' => 'Password', 'type' => 'password', 'attrs' => 'minlength="8" autocomplete="new-password"', 'msg' => 'Password must be at least 8 characters'])
                        @include('partials.field', ['name' => 'password_confirmation', 'label' => 'Confirm Password', 'type' => 'password', 'attrs' => 'autocomplete="new-password"', 'rule' => 'confirm', 'msg' => 'Passwords do not match'])
                    </div>
                </section>

                <section data-step>
                    <h2 class="h4 fw-bold mb-3 mt-4">Basic Information</h2>
                    <div class="row g-3">
                        @include('partials.field', ['name' => 'full_name', 'label' => 'Full Name', 'attrs' => 'maxlength="100" autocomplete="name"', 'msg' => 'Full name is required'])
                        @include('partials.field', ['name' => 'date_of_birth', 'label' => 'Date of Birth', 'type' => 'date', 'col' => 'col-md-6', 'attrs' => 'min="1900-01-02" max="'.today()->subDay()->format('Y-m-d').'" autocomplete="bday"', 'msg' => 'Please enter a valid date of birth'])
                        @include('partials.field', ['name' => 'gender', 'label' => 'Gender', 'type' => 'radio', 'col' => 'col-md-6', 'options' => ['M' => 'Male', 'F' => 'Female', 'O' => 'Other'], 'msg' => 'Please select a gender'])
                        @include('partials.field', ['name' => 'alternate_contact', 'label' => 'Alternate Contact Number (Optional)', 'type' => 'tel', 'optional' => true, 'attrs' => 'pattern="[0-9]{10}" maxlength="10" inputmode="numeric"', 'msg' => 'Alternate number must be 10 digits'])
                        @include('partials.field', ['name' => 'permanent_address', 'label' => 'Permanent Address', 'type' => 'textarea', 'msg' => 'Permanent address is required'])
                        @include('partials.field', ['name' => 'current_address', 'label' => 'Current Address', 'type' => 'textarea', 'msg' => 'Current address is required'])
                        @include('partials.field', ['name' => 'location', 'label' => 'Area and City', 'attrs' => 'maxlength="255" placeholder="e.g. Saket, Delhi"', 'hint' => 'Shown publicly so students near you can find you. Do not write your full address.', 'msg' => 'Please enter your area and city'])
                    </div>
                    <h2 class="h4 fw-bold mb-3 mt-4">Qualification &amp; Experience</h2>
                    <div class="row g-3">
                        @include('partials.field', ['name' => 'experience', 'label' => 'Teaching Experience (in years)', 'type' => 'number', 'col' => 'col-md-6', 'attrs' => 'min="0" max="60" step="1"', 'msg' => 'Enter your experience in years, from 0 to 60'])
                        @include('partials.field', ['name' => 'expected_fees', 'label' => 'Expected Fees per hour (₹, minimum 100)', 'type' => 'number', 'col' => 'col-md-6', 'attrs' => 'min="100" max="1000000" step="0.01"', 'msg' => 'Expected fees must be at least ₹100'])
                        @include('partials.field', ['name' => 'qualifications', 'label' => 'Qualifications', 'attrs' => 'maxlength="255" placeholder="e.g. B.Tech, M.Tech, PhD"', 'msg' => 'Qualifications are required'])
                    </div>
                    <h2 class="h4 fw-bold mb-3 mt-4">Additional Details</h2>
                    <div class="row g-3">
                        @include('partials.field', ['name' => 'vehicle_owned', 'label' => 'Vehicle Owned?', 'type' => 'radio', 'col' => 'col-md-6', 'options' => [1 => 'Yes', 0 => 'No'], 'msg' => 'Please tell us if you own a vehicle'])
                        @include('partials.field', ['name' => 'teaching_mode', 'label' => 'Preferred Teaching Mode', 'type' => 'radio', 'col' => 'col-md-6', 'options' => array_combine(\App\Models\Teacher::MODES, \App\Models\Teacher::MODES), 'msg' => 'Please select a teaching mode'])
                    </div>
                    <h2 class="h4 fw-bold mb-1 mt-4">Verification Documents</h2>
                    <p class="small text-muted">PDF, JPG or PNG, up to 5 MB each. Photo: JPG or PNG, up to 2 MB. Only our team can open these files.</p>
                    <div class="row g-3">
                        @include('partials.field', ['name' => 'id_type', 'label' => 'ID Type', 'type' => 'select', 'col' => 'col-md-6', 'options' => ['Aadhaar Card', 'PAN Card', 'Passport', 'Voter ID', 'Driving Licence'], 'msg' => 'Please select an ID type'])
                        @foreach([
                            ['id_proof', 'ID Proof', 5], ['photo', 'Passport-size Photo', 2], ['qualification', 'Highest Qualification Certificate', 5],
                            ['address_proof', 'Address Proof', 5], ['experience_certificate', 'Experience Certificate (Optional)', 5],
                        ] as [$name, $label, $mb])
                            @include('partials.field', ['name' => $name, 'label' => $label, 'type' => 'file', 'col' => 'col-md-6', 'rule' => 'file', 'optional' => $name === 'experience_certificate',
                                'attrs' => 'data-mb="'.$mb.'" accept="'.($name === 'photo' ? '' : '.pdf,').'.jpg,.jpeg,.png"', 'msg' => 'Please choose a file: '.str_replace(' (Optional)', '', $label)])
                        @endforeach
                    </div>
                </section>

                <section data-step>
                    <h2 class="h4 fw-bold mb-1 mt-4">Subjects You Can Teach</h2>
                    <p class="text-muted">Choose a class, then select all the subjects that you are qualified to teach.</p>
                    <div data-field="class_subjects" data-rule="any" data-msg="Please select at least one subject">
                        @include('partials.subject-picker', ['picked' => (array) old('class_subjects', [])])
                        <div class="text-danger small mt-2" data-error>@error('class_subjects'){{ $message }}@enderror</div>
                    </div>
                    <div class="mt-4" data-field="confirm" data-msg="Please confirm that your details are correct">
                        <div class="form-check"><input class="form-check-input" type="checkbox" name="confirm" value="1" id="confirm" required><label class="form-check-label" for="confirm">I confirm that the details and documents I have given are correct.</label></div>
                        <div class="text-danger small mt-1" data-error>@error('confirm'){{ $message }}@enderror</div>
                    </div>
                </section>

                <div class="d-flex gap-2 mt-4">
                    <button type="button" class="btn btn-light border rounded-pill px-4" id="prev" hidden><i class="bi bi-chevron-left me-1"></i>Previous</button>
                    <button type="button" class="btn btn-hth rounded-pill flex-fill py-2" id="next" hidden>Next<i class="bi bi-chevron-right ms-2"></i></button>
                    <button class="btn btn-hth rounded-pill flex-fill py-2" id="submit">Submit Application</button>
                </div>
                <p class="text-center small mt-3 mb-0">Already have an account? <a class="text-success" href="{{ route('login') }}">Sign In here</a></p>
                <div class="alert alert-danger small mt-3 mb-0" id="summary" role="alert" hidden></div>
            </form>
            @endif
        </div>
    </div>
</div>

<section class="text-center py-5">
    <h2 class="h3 fw-bold mb-4">Earning Potential</h2>
    <div class="row g-4 justify-content-center">
        @foreach([['Minimum', '₹ 10,000+', 'per month @2hr/day'], ['Maximum', '₹ 25,000+', 'per month @3-5hr/day']] as [$label, $amount, $note])
            <div class="col-md-5 col-lg-4"><div class="earn p-4">{{ $label }}<div class="h2 fw-bold mb-0" style="color:#0f7a67">{{ $amount }}</div><small>{{ $note }}</small></div></div>
        @endforeach
    </div>
    <a href="#register" class="btn btn-hth rounded-pill px-4 py-2 mt-4 fw-bold">Register Now</a>
</section>

<section class="text-center pb-5">
    <h2 class="display-6 fw-bold">Join HomeTeacherHub as a Tutor</h2>
    <p class="text-muted mb-4">Start teaching online and earn from home</p>
    <div class="row g-4">
        @foreach([['bi-clipboard-check', '1. Post Free Requirement', 'Share your teaching profile'], ['bi-lightning-charge', '2. Instant Responses', 'Get matched with students'], ['bi-people', '3. Compare, Hire and Learn', 'Connect and start teaching']] as [$icon, $h, $p])
            <div class="col-md-4"><span class="join-icon"><i class="bi {{ $icon }}"></i></span><h3 class="h6 fw-bold mb-1">{{ $h }}</h3><small class="text-muted">{{ $p }}</small></div>
        @endforeach
    </div>
</section>

@include('partials.needs')

<section class="mx-auto py-4" style="max-width:860px">
    @foreach([
        'Online Classes' => 'Teach one student at a time from your own desk. You decide the hours, the family sees your profile, and lessons fit around school and work.',
        'Online Classes for All Subjects' => 'From nursery activities to Class XII Physics, list every class and subject you are comfortable with. Enquiries are matched to exactly what you select.',
        'Online College Courses' => 'Graduates and professionals can offer help with B.Com, B.Tech, BCA, MCA and other college subjects, where students often look for a specialist.',
        'Online Courses' => 'Short, focused courses work well for languages, programming or exam revision. Agree the number of classes and the fee with the student before you begin.',
        'Online Education' => 'Students in smaller towns can learn from a teacher in another city. A quiet room, a steady connection and a shared notebook are enough to start.',
        'Online Learning' => 'Short explanations, plenty of practice and quick feedback keep students interested on screen. Share notes after each class so parents can follow progress.',
        'Online Learning Platforms' => 'HomeTeacherHub keeps things simple for tutors: one profile, enquiries that match it, and no commission on what a family pays you.',
        'Online School' => 'Students who attend school online often want a tutor to clear doubts and keep a routine. Regular evening sessions suit them well.',
        'Online Study' => 'Help a student plan the week, revise little and often, and practise with past papers. Small steady goals beat last-minute study.',
        'Online Training Courses' => 'Spoken English, accounting tools and computer skills are useful at any age. Add these subjects if you can teach them.',
        'Online Tuition' => 'Choose Online, Onsite or Hybrid as your teaching mode. You can change it any time in Settings.',
        'CBSE Online Classes' => 'If you know the CBSE syllabus and exam pattern, mention it in your qualifications. Many parents look for this experience in Classes IX to XII.',
    ] as $h => $p)
        <h2 class="h5 fw-bold mt-4">{{ $h }}</h2><p class="text-muted">{{ $p }}</p>
    @endforeach
</section>

@unless($done)
<script>
(function () {
    const form = document.getElementById('tutor-form'), panes = [...form.querySelectorAll('[data-step]')], dots = document.getElementById('steps').children;
    const [prev, next, submit, summary] = ['prev', 'next', 'submit', 'summary'].map(id => document.getElementById(id));
    let now = 0;

    // Returns the error text for one field, or '' when it is fine.
    function problem(field) {
        const inputs = [...field.querySelectorAll('input, select, textarea')], el = inputs[0], msg = field.dataset.msg;
        if (field.dataset.rule === 'any') return inputs.some(i => i.checked) ? '' : msg;
        if (field.dataset.rule === 'confirm') return el.value && el.value === form.elements.password.value ? '' : msg;
        if (field.dataset.rule === 'file' && el.files[0]) {
            const file = el.files[0];
            if (!el.accept.split(',').includes('.' + file.name.split('.').pop().toLowerCase())) return 'Allowed file types: ' + el.accept.replace(/\./g, '').replace(/,/g, ', ').toUpperCase();
            if (file.size > el.dataset.mb * 1024 * 1024) return 'File must be smaller than ' + el.dataset.mb + ' MB';
        }
        const blank = el.required && !['radio', 'checkbox', 'file'].includes(el.type) && !el.value.trim();
        const short = el.minLength > 0 && el.value.length < el.minLength;
        return blank || short || inputs.some(i => !i.validity.valid) ? msg : '';
    }
    function mark(field, text) {
        field.classList.toggle('bad', !!text);
        field.querySelector('[data-error]').textContent = text;
        field.querySelectorAll('input, select, textarea').forEach(i => text ? i.setAttribute('aria-invalid', 'true') : i.removeAttribute('aria-invalid'));
    }
    function showSummary(list) {
        summary.hidden = !list.length;
        summary.replaceChildren(...list.map(t => { const d = document.createElement('div'); d.textContent = t; return d; }));
    }
    function check(i) {
        const bad = [...panes[i].querySelectorAll('[data-field]')].filter(f => { const t = problem(f); mark(f, t); return t; });
        showSummary(bad.map(f => f.querySelector('[data-error]').textContent));
        bad[0]?.querySelector('input, select, textarea')?.focus();
        return !bad.length;
    }
    function show(i) {
        now = i;
        panes.forEach((p, k) => p.hidden = k !== i);
        [...dots].forEach((d, k) => { d.classList.toggle('on', k <= i); k === i ? d.setAttribute('aria-current', 'step') : d.removeAttribute('aria-current'); });
        prev.hidden = i === 0; next.hidden = i === 2; submit.hidden = i !== 2;
    }
    function go(i) { showSummary([]); show(i); document.getElementById('register').scrollIntoView(); }

    next.addEventListener('click', () => check(now) && go(now + 1));
    prev.addEventListener('click', () => go(now - 1));
    // Check a field when the person leaves it, and clear its error as soon as it is fixed.
    form.addEventListener('change', e => {
        const f = e.target.closest('[data-field]');
        if (f) mark(f, problem(f));
        if (e.target.name === 'password' && form.elements.password_confirmation.value) mark(form.querySelector('[data-field=password_confirmation]'), problem(form.querySelector('[data-field=password_confirmation]')));
    });
    form.addEventListener('input', e => { const f = e.target.closest('.bad'); if (f && !problem(f)) mark(f, ''); });
    form.addEventListener('keydown', e => { if (e.key === 'Enter' && now < 2 && e.target.tagName === 'INPUT') { e.preventDefault(); next.click(); } });

    // Send in the background: if the server finds a problem, the chosen files stay in the form.
    form.addEventListener('submit', async e => {
        e.preventDefault();
        const wrong = panes.findIndex((p, i) => !check(i));
        if (wrong > -1) { show(wrong); check(wrong); return; }
        submit.disabled = true;
        try {
            const res = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
            if (res.ok) { location.assign((await res.json()).redirect + '?done=1'); return; }
            if (res.status !== 422) throw res.status;
            const errors = Object.entries((await res.json()).errors);
            let first = 2;
            errors.forEach(([key, [text]]) => {
                const f = form.querySelector('[data-field="' + key.split('.')[0] + '"]');
                if (f) { mark(f, text); first = Math.min(first, panes.findIndex(p => p.contains(f))); }
            });
            go(first);
            showSummary(errors.map(([, [text]]) => text));
        } catch (status) {
            showSummary([{ 413: 'Your files are too large together. Please choose smaller files.', 419: 'This page has expired. Please reload it and try again.', 429: 'Too many attempts. Please wait a minute and try again.' }[status] || 'Could not send the form. Please check your connection and try again.']);
        }
        submit.disabled = false;
    });

    // Without JavaScript the server's own errors are already printed; open the first step that has one.
    show(Math.max(0, panes.findIndex(p => [...p.querySelectorAll('[data-error]')].some(d => d.textContent.trim()))));
})();
</script>
@endunless
@endsection
