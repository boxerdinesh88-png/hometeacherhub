@extends('layouts.admin')
@section('title', 'Edit Teacher')
@section('content')
<div class="panel">
    <div class="d-flex justify-content-between mb-3">
        <h5 class="mb-0">Tutor ID: {{ $teacher->id }}</h5>
        <small class="text-muted"><em>No active subscription — Remaining Leads: 0 / 0</em></small>
    </div>
    <form method="post" action="{{ route('admin.teachers.update', $teacher) }}">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">First Name</label>
                <input name="first_name" value="{{ old('first_name', $teacher->first_name) }}" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Last Name</label>
                <input name="last_name" value="{{ old('last_name', $teacher->last_name) }}" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Email</label>
                <input value="{{ $teacher->email }}" class="form-control" disabled></div>
            <div class="col-md-6"><label class="form-label">Phone Number</label>
                <input name="phone" value="{{ old('phone', $teacher->phone) }}" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label">Gender</label>
                <select name="gender" class="form-select">
                    @foreach(['M' => 'Male', 'F' => 'Female', 'O' => 'Other'] as $v => $l)
                        <option value="{{ $v }}" @selected($teacher->gender === $v)>{{ $l }}</option>
                    @endforeach
                </select></div>
            <div class="col-md-4"><label class="form-label">Experience</label>
                <input type="number" name="experience" value="{{ old('experience', $teacher->experience) }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Expected Fees</label>
                <input type="number" step="0.01" name="expected_fees" value="{{ old('expected_fees', $teacher->expected_fees) }}" class="form-control"></div>
            <div class="col-md-4 d-flex align-items-end">
                <div class="form-check"><input class="form-check-input" type="checkbox" name="vehicle_owned" value="1" id="v" @checked($teacher->vehicle_owned)>
                    <label class="form-check-label" for="v">Vehicle Owned</label></div></div>
            <div class="col-md-4"><label class="form-label">Teaching Modes</label>
                <select name="teaching_mode" class="form-select">
                    @foreach(['Online', 'Offline', 'Teacher Place', 'Institute'] as $m)
                        <option @selected($teacher->teaching_mode === $m)>{{ $m }}</option>
                    @endforeach
                </select></div>
            <div class="col-md-4"><label class="form-label">Confirmed Location</label>
                <input name="location" value="{{ old('location', $teacher->location) }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Qualifications</label>
                <input name="qualifications" value="{{ old('qualifications', $teacher->qualifications) }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Alternate Contact</label>
                <input name="alternate_contact" value="{{ old('alternate_contact', $teacher->alternate_contact) }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Permanent Address</label>
                <input name="permanent_address" value="{{ old('permanent_address', $teacher->permanent_address) }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Billing Address</label>
                <input name="billing_address" value="{{ old('billing_address', $teacher->billing_address) }}" class="form-control"></div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <a href="{{ route('admin.teachers') }}" class="btn btn-secondary">Back</a>
            <button class="btn btn-primary">Save</button>
        </div>
    </form>
</div>
<div class="panel mt-4">
    <h5 class="mb-3">Uploaded Documents</h5>
    @forelse($teacher->documents as $doc)
        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
            <div>
                <strong>{{ \App\Models\TeacherDocument::TYPES[$doc->type] ?? $doc->type }}</strong>
                @if($doc->label)<small class="text-muted"> — {{ $doc->label }}</small>@endif
                <div class="small text-muted">{{ $doc->original_name }}</div>
            </div>
            <a href="{{ route('admin.documents.download', $doc) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-download me-1"></i>Download</a>
        </div>
    @empty
        <p class="text-muted mb-0">No documents uploaded.</p>
    @endforelse
</div>
@endsection
