@extends('layouts.admin')
@section('title', $enquiry->exists ? 'Edit Enquiry' : 'Create Enquiry')
@section('content')
@php
    $picked = old('subjects', array_values(array_filter(array_map('trim', explode(',', (string) $enquiry->subjects)))));
    $grade = old('grade', $enquiry->grade);
    $map = [];
    foreach (config('teaching') as $row) { foreach ($row['classes'] as $c) { $map[$c] = $row['subjects']; } }
    if ($grade && ! isset($map[$grade])) { $map[$grade] = $picked; }
@endphp
<form method="post" action="{{ $enquiry->exists ? route('admin.enquiries.update', $enquiry) : route('admin.enquiries.store') }}" class="card-w" id="enquiry-form">
    @csrf @if($enquiry->exists) @method('PUT') @endif
    <fieldset class="row g-4" @if($enquiry->exists) @cannot('enquiries.edit') disabled @endcannot @endif>
        <div class="col-md-4"><label class="form-label" for="student_name">Full Name</label><input name="student_name" id="student_name" value="{{ old('student_name', $enquiry->student_name) }}" class="form-control" maxlength="120" required></div>
        <div class="col-md-4"><label class="form-label" for="phone">Phone Number</label><input name="phone" id="phone" value="{{ old('phone', $enquiry->phone) }}" class="form-control" inputmode="tel" maxlength="20" required></div>
        <div class="col-md-4"><label class="form-label" for="gender_required">Gender</label><select name="gender_required" id="gender_required" class="form-select">@foreach(['Male', 'Female', 'Any'] as $g)<option @selected(old('gender_required', $enquiry->gender_required) === $g)>{{ $g }}</option>@endforeach</select></div>
        <div class="col-md-4"><label class="form-label" for="location">Location</label><input name="location" id="location" value="{{ old('location', $enquiry->location) }}" class="form-control" maxlength="255"></div>
        <div class="col-md-4"><label class="form-label" for="teaching_mode">Teaching Mode</label><select name="teaching_mode" id="teaching_mode" class="form-select">@foreach(['Online', 'Offline', 'Teacher Place', 'Institute'] as $m)<option @selected(old('teaching_mode', $enquiry->teaching_mode) === $m)>{{ $m }}</option>@endforeach</select></div>
        <div class="col-md-4"><label class="form-label" for="grade">Class</label><select name="grade" id="grade" class="form-select" required><option value="">-- Select Class --</option>@foreach(array_keys($map) as $c)<option @selected((string) $grade === (string) $c)>{{ $c }}</option>@endforeach</select></div>
        <div class="col-md-4"><label class="form-label" for="subject-input">Subjects <span class="text-danger">*</span></label>
            <div id="chips" class="d-flex flex-wrap gap-1 mb-1"></div>
            <input id="subject-input" class="form-control" list="subject-list" autocomplete="off" placeholder="Select class first" aria-describedby="subject-hint"><datalist id="subject-list"></datalist>
            <div class="hint fst-italic" id="subject-hint">Choose class above, then type to search and add subjects.</div>
            <noscript>@foreach($picked as $s)<input type="hidden" name="subjects[]" value="{{ $s }}">@endforeach</noscript></div>
        <div class="col-md-4"><label class="form-label" for="sessions_per_month">Sessions per Month</label><input type="number" min="0" max="60" name="sessions_per_month" id="sessions_per_month" value="{{ old('sessions_per_month', $enquiry->sessions_per_month) }}" class="form-control"></div>
        <div class="col-md-4"><label class="form-label" for="budget">Budget</label><input name="budget" id="budget" value="{{ old('budget', $enquiry->budget) }}" class="form-control" maxlength="60"><div class="hint fst-italic">Enter like: 4000 INR or 5000 - 6000</div></div>
        <div class="col-md-4"><label class="form-label" for="start_date">Start Date</label><input type="date" name="start_date" id="start_date" value="{{ old('start_date', $enquiry->start_date?->format('Y-m-d')) }}" class="form-control"></div>
        <div class="col-md-4"><label class="form-label" for="email">Email (optional)</label><input type="email" name="email" id="email" value="{{ old('email', $enquiry->email) }}" class="form-control" maxlength="255"></div>
        <div class="col-12"><label class="form-label" for="requirements">Requirements</label><textarea name="requirements" id="requirements" rows="4" class="form-control" maxlength="2000">{{ old('requirements', $enquiry->requirements) }}</textarea></div>
    </fieldset>
    <div class="d-flex justify-content-end gap-2 mt-4"><a href="{{ route($enquiry->status === 'Closed' ? 'admin.enquiries.previous' : 'admin.enquiries') }}" class="b gray3">Back</a>
        @if(! $enquiry->exists || auth()->user()->can('enquiries.edit'))<button class="b blue6 fw-semibold">{{ $enquiry->exists ? 'Update' : 'Create' }}</button>@endif</div>
</form>
@push('scripts')
<script>
(function () {
    const map = @json($map), grade = document.getElementById('grade'), input = document.getElementById('subject-input'), list = document.getElementById('subject-list'), chips = document.getElementById('chips');
    let picked = @json(array_values($picked));
    function draw() {
        const all = map[grade.value] || [];
        input.disabled = !grade.value; input.placeholder = grade.value ? 'Type to search subjects' : 'Select class first';
        list.replaceChildren(...all.filter(s => !picked.includes(s)).map(s => { const o = document.createElement('option'); o.value = s; return o; }));
        chips.replaceChildren(...picked.map(s => {
            const c = document.createElement('span'), h = document.createElement('input'), x = document.createElement('button');
            c.className = 'pill blue'; c.textContent = s; h.type = 'hidden'; h.name = 'subjects[]'; h.value = s;
            x.type = 'button'; x.className = 'act py-0 pe-0 ps-2 text-decoration-none'; x.textContent = '×'; x.setAttribute('aria-label', 'Remove ' + s);
            x.onclick = () => { picked = picked.filter(p => p !== s); draw(); input.focus(); };
            c.append(h, x); return c;
        }));
        input.setCustomValidity(picked.length ? '' : 'Please add at least one subject.');
    }
    function add() {
        const s = (map[grade.value] || []).find(s => s.toLowerCase() === input.value.trim().toLowerCase());
        if (s && !picked.includes(s)) picked.push(s);
        if (s) { input.value = ''; draw(); }
        else if (input.value.trim()) input.setCustomValidity('Please pick a subject from the list, or clear this box.');
        else draw();
    }
    input.addEventListener('input', add);
    input.addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); add(); } });
    grade.addEventListener('change', () => { picked = picked.filter(s => (map[grade.value] || []).includes(s)); draw(); });
    draw();
})();
</script>
@endpush
@endsection
