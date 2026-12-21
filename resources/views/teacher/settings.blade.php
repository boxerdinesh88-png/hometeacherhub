@extends('layouts.teacher')
@section('title', 'Profile Settings')
@section('content')
<div class="panel">
<form method="post" action="{{ route('teacher.settings.update') }}">
    @csrf
    <h6 class="mb-3">Personal Information</h6>
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">First Name</label>
            <input name="first_name" value="{{ old('first_name', $teacher->first_name) }}" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Last Name</label>
            <input name="last_name" value="{{ old('last_name', $teacher->last_name) }}" class="form-control"></div>
        <div class="col-md-6"><label class="form-label">Email</label>
            <input value="{{ $teacher->email }}" class="form-control" disabled></div>
        <div class="col-md-6"><label class="form-label">Phone Number</label>
            <input name="phone" value="{{ old('phone', $teacher->phone) }}" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Alternate Contact</label>
            <input name="alternate_contact" value="{{ old('alternate_contact', $teacher->alternate_contact) }}" class="form-control"></div>
        <div class="col-md-6"><label class="form-label">Gender</label>
            <select name="gender" class="form-select">
                @foreach(['M' => 'Male', 'F' => 'Female', 'O' => 'Other'] as $v => $l)
                    <option value="{{ $v }}" @selected($teacher->gender === $v)>{{ $l }}</option>
                @endforeach
            </select></div>
    </div>
    <h6 class="mt-4 mb-3">Professional Details</h6>
    <div class="row g-3">
        <div class="col-md-4"><label class="form-label">Experience (years)</label>
            <input type="number" name="experience" value="{{ old('experience', $teacher->experience) }}" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Expected Fees</label>
            <input type="number" step="0.01" name="expected_fees" value="{{ old('expected_fees', $teacher->expected_fees) }}" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Qualifications</label>
            <input name="qualifications" value="{{ old('qualifications', $teacher->qualifications) }}" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Teaching Mode</label>
            <select name="teaching_mode" class="form-select">
                @foreach(['Online', 'Offline', 'Teacher Place', 'Institute'] as $m)
                    <option @selected($teacher->teaching_mode === $m)>{{ $m }}</option>
                @endforeach
            </select></div>
        <div class="col-md-4"><label class="form-label">Confirmed Location</label>
            <input name="location" value="{{ old('location', $teacher->location) }}" class="form-control"></div>
        <div class="col-md-4 d-flex align-items-end">
            <div class="form-check"><input class="form-check-input" type="checkbox" name="vehicle_owned" value="1" id="v" @checked($teacher->vehicle_owned)>
                <label class="form-check-label" for="v">Vehicle Owned</label></div></div>
        <div class="col-md-6"><label class="form-label">Permanent Address</label>
            <input name="permanent_address" value="{{ old('permanent_address', $teacher->permanent_address) }}" class="form-control"></div>
        <div class="col-md-6"><label class="form-label">Billing Address</label>
            <input name="billing_address" value="{{ old('billing_address', $teacher->billing_address) }}" class="form-control"></div>
    </div>
    <button class="btn btn-primary mt-4">Save Changes</button>
</form>
</div>
@endsection
