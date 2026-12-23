@extends('layouts.teacher')
@section('title', 'Profile Settings')
@section('heading', 'Profile Settings')
@section('subtitle', 'Manage your personal details, professional information, and teaching subjects')
@section('content')
@php
    // Stay on the tab that was just saved, or that has an error.
    $tab = old('section', session('section', 'personal'));
    $picked = $teacher->pickedSubjects();
@endphp
<div class="mx-auto" style="max-width: 900px">
<ul class="nav nav-pills nav-fill tab-bar mb-4 small" role="tablist">
    @foreach(['personal' => ['Personal Details', 'bi-person'], 'professional' => ['Professional Details', 'bi-briefcase'], 'subjects' => ['Teaching Subjects', 'bi-book']] as $key => [$label, $icon])
        <li class="nav-item" role="presentation"><button type="button" class="nav-link py-1 {{ $tab === $key ? 'active' : '' }}" data-bs-toggle="pill" data-bs-target="#tab-{{ $key }}" role="tab" aria-controls="tab-{{ $key }}" aria-selected="{{ $tab === $key ? 'true' : 'false' }}"><i class="bi {{ $icon }} me-2"></i>{{ $label }}</button></li>
    @endforeach
</ul>
<div class="tab-content panel">
    <form method="post" action="{{ route('teacher.settings.update') }}" id="tab-personal" class="tab-pane {{ $tab === 'personal' ? 'show active' : '' }}" role="tabpanel">
        @csrf<input type="hidden" name="section" value="personal">
        <h2 class="h6 fw-bold mb-3"><i class="bi bi-person me-2"></i>Personal Information</h2>
        <div class="row g-3">
            @foreach([
                ['first_name', 'First Name', 'text', true], ['last_name', 'Last Name', 'text', false],
                ['email', 'Email', 'email', true], ['phone', 'Phone Number', 'tel', true],
                ['alternate_contact', 'Alternate Contact', 'tel', false], ['date_of_birth', 'Date of Birth', 'date', false],
            ] as [$name, $label, $type, $required])
                <div class="col-md-6"><label class="form-label small" for="{{ $name }}">{{ $label }}</label>
                    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" class="form-control @error($name) is-invalid @enderror" @required($required)
                        value="{{ old($name, $type === 'date' ? $teacher->$name?->format('Y-m-d') : $teacher->$name) }}">
                    @if($name === 'email')<div class="form-text">You also use this email to log in.</div>@endif</div>
            @endforeach
        </div>
        <div class="text-end mt-4"><button class="btn btn-dark btn-sm px-3">Save Personal Details</button></div>
    </form>

    <form method="post" action="{{ route('teacher.settings.update') }}" id="tab-professional" class="tab-pane {{ $tab === 'professional' ? 'show active' : '' }}" role="tabpanel">
        @csrf<input type="hidden" name="section" value="professional">
        <h2 class="h6 fw-bold mb-3"><i class="bi bi-briefcase me-2"></i>Professional Information</h2>
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label small" for="gender">Gender</label>
                <select id="gender" name="gender" class="form-select">
                    @foreach(['M' => 'Male', 'F' => 'Female', 'O' => 'Other'] as $v => $l)<option value="{{ $v }}" @selected(old('gender', $teacher->gender) === $v)>{{ $l }}</option>@endforeach
                </select></div>
            <div class="col-md-6"><label class="form-label small" for="experience">Experience (years)</label>
                <input type="number" min="0" max="60" id="experience" name="experience" value="{{ old('experience', $teacher->experience) }}" class="form-control @error('experience') is-invalid @enderror" required></div>
            <div class="col-md-6"><label class="form-label small" for="qualifications">Qualification</label>
                <input id="qualifications" name="qualifications" value="{{ old('qualifications', $teacher->qualifications) }}" class="form-control @error('qualifications') is-invalid @enderror"></div>
            <div class="col-md-6"><label class="form-label small" for="expected_fees">Expected Fees (per hour)</label>
                <input type="number" min="0" step="0.01" id="expected_fees" name="expected_fees" value="{{ old('expected_fees', $teacher->expected_fees) }}" class="form-control @error('expected_fees') is-invalid @enderror" required></div>
            <div class="col-md-6"><label class="form-label small" for="location">Confirmed Location</label>
                <input id="location" name="location" value="{{ old('location', $teacher->location) }}" class="form-control @error('location') is-invalid @enderror">
                <div class="form-text">Shown publicly. Write only your area and city.</div></div>
            <div class="col-md-6"><label class="form-label small" for="teaching_mode">Teaching Mode</label>
                <select id="teaching_mode" name="teaching_mode" class="form-select">
                    @foreach(\App\Models\Teacher::MODES as $m)<option @selected(old('teaching_mode', $teacher->teaching_mode) === $m)>{{ $m }}</option>@endforeach
                </select></div>
        </div>
        <h2 class="h6 fw-bold mt-4 mb-3"><i class="bi bi-truck me-2"></i>Additional Details</h2>
        <div class="row g-3">
            <div class="col-12"><label class="form-label small" for="vehicle_owned">Vehicle Owned</label>
                <select id="vehicle_owned" name="vehicle_owned" class="form-select">
                    @foreach([1 => 'Yes', 0 => 'No'] as $v => $l)<option value="{{ $v }}" @selected((int) old('vehicle_owned', $teacher->vehicle_owned) === $v)>{{ $l }}</option>@endforeach
                </select></div>
            @foreach(['permanent_address' => 'Permanent Address', 'current_address' => 'Current Address', 'billing_address' => 'Billing Address'] as $name => $label)
                <div class="col-12"><label class="form-label small" for="{{ $name }}">{{ $label }}</label>
                    <textarea id="{{ $name }}" name="{{ $name }}" rows="2" maxlength="255" class="form-control @error($name) is-invalid @enderror">{{ old($name, $teacher->$name) }}</textarea></div>
            @endforeach
        </div>
        <div class="text-end mt-4"><button class="btn btn-dark btn-sm px-3">Save Professional Details</button></div>
    </form>

    <form method="post" action="{{ route('teacher.settings.update') }}" id="tab-subjects" class="tab-pane {{ $tab === 'subjects' ? 'show active' : '' }}" role="tabpanel">
        @csrf<input type="hidden" name="section" value="subjects">
        <h2 class="h6 fw-bold mb-3"><i class="bi bi-book me-2"></i>Select Teaching Subjects</h2>
        @include('partials.subject-picker')
        <div class="text-end mt-4"><button class="btn btn-dark btn-sm px-3">Save Subject Selection</button></div>
    </form>
</div>
</div>
@endsection
