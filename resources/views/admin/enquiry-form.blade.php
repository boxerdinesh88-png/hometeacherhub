@extends('layouts.admin')
@section('title', $enquiry->exists ? 'Edit Enquiry' : 'Create Enquiry')
@section('content')
@php
    $isNew = ! $enquiry->exists;
    $action = $isNew ? route('admin.enquiries.store') : route('admin.enquiries.update', $enquiry);
@endphp
<div class="panel">
<form method="post" action="{{ $action }}">
    @csrf
    @unless($isNew) @method('PUT') @endunless
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Full Name</label>
            <input name="student_name" value="{{ old('student_name', $enquiry->student_name) }}" class="form-control" required></div>
        <div class="col-md-6"><label class="form-label">Phone Number</label>
            <input name="phone" value="{{ old('phone', $enquiry->phone) }}" class="form-control" required></div>
        <div class="col-md-4"><label class="form-label">Gender</label>
            <select name="gender_required" class="form-select">
                @foreach(['Any', 'Male', 'Female'] as $g)<option @selected($enquiry->gender_required === $g)>{{ $g }}</option>@endforeach
            </select></div>
        <div class="col-md-4"><label class="form-label">Teaching Mode</label>
            <select name="teaching_mode" class="form-select">
                @foreach(['Online', 'Offline', 'Teacher Place', 'Institute'] as $m)<option @selected($enquiry->teaching_mode === $m)>{{ $m }}</option>@endforeach
            </select></div>
        <div class="col-md-4"><label class="form-label">Status</label>
            <select name="status" class="form-select">
                @foreach(['Open', 'Closed'] as $s)<option @selected(($enquiry->status ?? 'Open') === $s)>{{ $s }}</option>@endforeach
            </select></div>
        <div class="col-md-4"><label class="form-label">Class</label>
            <input name="grade" value="{{ old('grade', $enquiry->grade) }}" class="form-control" required></div>
        <div class="col-md-4"><label class="form-label">Subjects</label>
            <input name="subjects" value="{{ old('subjects', $enquiry->subjects ?: 'All Subjects') }}" class="form-control" required></div>
        <div class="col-md-4"><label class="form-label">Sessions per Month</label>
            <input type="number" name="sessions_per_month" value="{{ old('sessions_per_month', $enquiry->sessions_per_month) }}" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Budget</label>
            <input name="budget" value="{{ old('budget', $enquiry->budget) }}" class="form-control">
            <small class="text-muted">Enter like: 4000 INR or 5000 - 6000</small></div>
        <div class="col-md-4"><label class="form-label">Location</label>
            <input name="location" value="{{ old('location', $enquiry->location) }}" class="form-control"></div>
        <div class="col-12"><label class="form-label">Requirements</label>
            <textarea name="requirements" rows="3" class="form-control">{{ old('requirements', $enquiry->requirements) }}</textarea></div>
    </div>
    <div class="d-flex gap-2 mt-4">
        <a href="{{ route('admin.enquiries') }}" class="btn btn-secondary">Back</a>
        <button class="btn btn-primary">{{ $isNew ? 'Create' : 'Update' }}</button>
    </div>
</form>
</div>
@endsection
