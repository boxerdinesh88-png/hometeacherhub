@extends('layouts.app')
@section('title', 'Become a Tutor')
@section('content')
<style>
    .tstep-ind { display: flex; justify-content: space-between; gap: 8px; margin-bottom: 24px; }
    .tstep-ind .item { flex: 1; text-align: center; font-size: .85rem; color: #6b7c78; }
    .tstep-ind .num { display: inline-flex; width: 30px; height: 30px; border-radius: 50%; align-items: center; justify-content: center; background: #d1ebe4; color: #0b2e27; font-weight: 700; margin-bottom: 4px; }
    .tstep-ind .item.active .num { background: #1a8a74; color: #fff; }
    .tstep-ind .item.active { color: #0b2e27; font-weight: 600; }
    .tstep-ind .item.done .num { background: #0f5f52; color: #fff; }
    .check-grid .form-check { border: 1px solid #d7e7e2; border-radius: 8px; padding: 8px 10px 8px 34px; }
</style>
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card card-hth p-4">
            <h5 class="mb-3"><i class="bi bi-mortarboard me-1"></i>Become a Teacher – HomeTeacherHub</h5>
            <ul class="list-unstyled">
                <li class="mb-3"><i class="bi bi-lightbulb me-2"></i><strong>Share your Knowledge</strong><br><small class="text-muted">Teach students across Delhi-NCR.</small></li>
                <li class="mb-3"><i class="bi bi-clock me-2"></i><strong>Work Part Time</strong><br><small class="text-muted">Choose the hours that suit you.</small></li>
                <li class="mb-3"><i class="bi bi-cash-coin me-2"></i><strong>Earn Extra Income</strong><br><small class="text-muted">Get paid for every class you teach.</small></li>
            </ul>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card card-hth"><div class="card-body p-4">
            <div class="btn-group w-100 mb-4">
                <a href="{{ route('login') }}" class="btn btn-outline-secondary"><i class="bi bi-box-arrow-in-right me-1"></i>Login to Your Profile</a>
                <span class="btn btn-hth"><i class="bi bi-person-plus me-1"></i>Register as a Tutor</span>
            </div>
            <h4 class="text-center mb-3">Create Your Tutor Account</h4>

            <div class="tstep-ind" id="tutor-indicator">
                @foreach(['Account', 'Details', 'Subjects', 'Complete'] as $i => $label)
                    <div class="item" data-ind="{{ $i }}"><span class="num">{{ $i + 1 }}</span><div>{{ $label }}</div></div>
                @endforeach
            </div>

            <form method="post" action="{{ route('tutor.store') }}" enctype="multipart/form-data" id="tutor-form">
                @csrf

                {{-- Step 1: Account --}}
                <div class="tutor-step" data-step="0">
                    <h6 class="fw-bold mb-3">Account</h6>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">First Name</label>
                            <input name="first_name" value="{{ old('first_name') }}" class="form-control @error('first_name') is-invalid @enderror" required>
                            @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><label class="form-label">Last Name</label>
                            <input name="last_name" value="{{ old('last_name') }}" class="form-control @error('last_name') is-invalid @enderror">
                            @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><label class="form-label">Phone Number</label>
                            <input name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" required>
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><label class="form-label">Email Address</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><label class="form-label">Password (min 8)</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><label class="form-label">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                            <div class="form-text">Type the same password again.</div></div>
                    </div>
                </div>

                {{-- Step 2: Details + documents --}}
                <div class="tutor-step d-none" data-step="1">
                    <h6 class="fw-bold mb-3">Details</h6>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Teaching Mode</label>
                            <select name="teaching_mode" class="form-select @error('teaching_mode') is-invalid @enderror">
                                @foreach(['Online', 'Offline', 'Teacher Place', 'Institute'] as $m)
                                    <option @selected(old('teaching_mode', 'Online') === $m)>{{ $m }}</option>
                                @endforeach
                            </select>
                            @error('teaching_mode')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><label class="form-label">Experience (years)</label>
                            <input type="number" name="experience" min="0" max="60" value="{{ old('experience', 0) }}" class="form-control @error('experience') is-invalid @enderror">
                            @error('experience')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    </div>

                    <h6 class="fw-bold mt-4 mb-1"><i class="bi bi-file-earmark-person me-1 text-success"></i>Verification Documents</h6>
                    <p class="small text-muted mb-3">Upload clear copies. ID, qualification and address proof: PDF, JPG or PNG, max 5 MB. Photo: JPG or PNG, max 2 MB. If the form shows an error, choose your files again.</p>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">ID Type</label>
                            <select name="id_type" class="form-select @error('id_type') is-invalid @enderror" required>
                                @foreach(['Aadhaar Card', 'PAN Card', 'Passport', 'Voter ID', 'Driving Licence'] as $idt)
                                    <option @selected(old('id_type') === $idt)>{{ $idt }}</option>
                                @endforeach
                            </select>
                            @error('id_type')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><label class="form-label">ID Proof <span class="text-danger">*</span></label>
                            <input type="file" name="id_proof" accept=".pdf,.jpg,.jpeg,.png" class="form-control @error('id_proof') is-invalid @enderror" required>
                            @error('id_proof')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><label class="form-label">Passport-size Photo <span class="text-danger">*</span></label>
                            <input type="file" name="photo" accept=".jpg,.jpeg,.png" class="form-control @error('photo') is-invalid @enderror" required>
                            @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><label class="form-label">Highest Qualification Certificate <span class="text-danger">*</span></label>
                            <input type="file" name="qualification" accept=".pdf,.jpg,.jpeg,.png" class="form-control @error('qualification') is-invalid @enderror" required>
                            @error('qualification')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><label class="form-label">Address Proof <span class="text-danger">*</span></label>
                            <input type="file" name="address_proof" accept=".pdf,.jpg,.jpeg,.png" class="form-control @error('address_proof') is-invalid @enderror" required>
                            @error('address_proof')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                        <div class="col-md-6"><label class="form-label">Experience Certificate <small class="text-muted">(optional)</small></label>
                            <input type="file" name="experience_certificate" accept=".pdf,.jpg,.jpeg,.png" class="form-control @error('experience_certificate') is-invalid @enderror">
                            @error('experience_certificate')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                    </div>
                </div>

                {{-- Step 3: Subjects and classes --}}
                <div class="tutor-step d-none" data-step="2">
                    <h6 class="fw-bold mb-3">Subjects</h6>
                    <label class="form-label">Subjects you teach <span class="text-danger">*</span></label>
                    <div class="row row-cols-2 row-cols-md-3 g-2 check-grid mb-3 @error('subjects') is-invalid @enderror">
                        @foreach($subjects as $sub)
                            <div class="col"><div class="form-check">
                                <input class="form-check-input" type="checkbox" name="subjects[]" value="{{ $sub }}" id="sub-{{ $loop->index }}" @checked(in_array($sub, old('subjects', [])))>
                                <label class="form-check-label" for="sub-{{ $loop->index }}">{{ $sub }}</label>
                            </div></div>
                        @endforeach
                    </div>
                    @error('subjects')<div class="text-danger small mb-3">{{ $message }}</div>@enderror

                    <label class="form-label">Classes you teach <small class="text-muted">(optional)</small></label>
                    <div class="row row-cols-2 row-cols-md-3 g-2 check-grid">
                        @foreach($classes as $cls)
                            <div class="col"><div class="form-check">
                                <input class="form-check-input" type="checkbox" name="classes[]" value="{{ $cls }}" id="cls-{{ $loop->index }}" @checked(in_array($cls, old('classes', [])))>
                                <label class="form-check-label" for="cls-{{ $loop->index }}">{{ $cls }}</label>
                            </div></div>
                        @endforeach
                    </div>
                    @error('classes')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                </div>

                {{-- Step 4: Complete --}}
                <div class="tutor-step d-none" data-step="3">
                    <h6 class="fw-bold mb-3">Complete</h6>
                    <p class="text-muted">Check your details. After you submit, our team reviews your documents before your profile goes live.</p>
                    <div class="form-check mb-2">
                        <input class="form-check-input @error('confirm') is-invalid @enderror" type="checkbox" name="confirm" value="1" id="confirm" @checked(old('confirm'))>
                        <label class="form-check-label" for="confirm">I confirm that the details and documents I have given are correct.</label>
                        @error('confirm')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger small py-2 mt-3" id="form-errors">Please fix the highlighted fields. Choose your files again before you submit.</div>
                @endif

                <div class="d-flex justify-content-between mt-4">
                    <button type="button" class="btn btn-outline-secondary" id="tutor-back">Back</button>
                    <button type="button" class="btn btn-hth" id="tutor-next">Next</button>
                    <button class="btn btn-hth d-none" id="tutor-submit">Submit</button>
                </div>
                <p class="text-center small mt-3 mb-0">Already have an account? <a href="{{ route('login') }}">Sign In here</a></p>
            </form>
        </div></div>
    </div>
</div>
<script>
    (function () {
        var form = document.getElementById('tutor-form');
        var steps = Array.prototype.slice.call(form.querySelectorAll('.tutor-step'));
        var dots = Array.prototype.slice.call(document.querySelectorAll('#tutor-indicator .item'));
        var back = document.getElementById('tutor-back');
        var next = document.getElementById('tutor-next');
        var submit = document.getElementById('tutor-submit');
        var current = 0;

        function show(i) {
            current = i;
            steps.forEach(function (s, idx) { s.classList.toggle('d-none', idx !== i); });
            dots.forEach(function (d, idx) {
                d.classList.toggle('active', idx === i);
                d.classList.toggle('done', idx < i);
            });
            back.classList.toggle('invisible', i === 0);
            next.classList.toggle('d-none', i === steps.length - 1);
            submit.classList.toggle('d-none', i !== steps.length - 1);
        }

        // Check only the visible step before moving on.
        function stepIsValid(i) {
            var fields = steps[i].querySelectorAll('input, select, textarea');
            for (var k = 0; k < fields.length; k++) {
                if (!fields[k].checkValidity()) {
                    fields[k].reportValidity();
                    return false;
                }
            }
            if (i === 2 && !steps[2].querySelector('input[name="subjects[]"]:checked')) {
                alert('Please select at least one subject.');
                return false;
            }
            return true;
        }

        next.addEventListener('click', function () {
            if (stepIsValid(current)) show(current + 1);
        });
        back.addEventListener('click', function () { show(Math.max(0, current - 1)); });

        // After a failed submit, open the step with the first error.
        var firstError = form.querySelector('.is-invalid') || document.getElementById('form-errors');
        var startAt = 0;
        if (firstError) {
            var owner = firstError.closest('.tutor-step');
            if (owner) startAt = steps.indexOf(owner);
        }
        show(startAt);
        if (firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
    })();
</script>
@endsection
