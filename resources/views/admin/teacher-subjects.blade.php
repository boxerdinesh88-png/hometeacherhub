@extends('layouts.admin')
@section('title', 'Update Class & Subjects')
@section('header', 'Welcome')
@section('content')
<form method="post" action="{{ route('admin.teachers.subjects.update', $teacher) }}" class="card-w">@csrf @method('PUT')
    <h2 class="text-center h4 fw-bold mb-3">Update Class &amp; Subjects</h2>
    <p class="text-center hint">{{ $teacher->fullName() }}</p>
    @foreach(config('teaching') as $row)
        @foreach($row['classes'] as $class)
            <fieldset class="border rounded-3 mb-4 overflow-hidden"><legend class="fs-6 fw-semibold px-3 py-2 mb-0 border-bottom" style="background:#eff6ff;color:#1e40af;float:none">{{ $class }}</legend>
                <div class="row g-2 p-3 small m-0">@foreach($row['subjects'] as $s)<div class="col-sm-6 col-lg-4 mt-1"><label class="form-check mb-0"><input class="form-check-input" type="checkbox" name="class_subjects[{{ $class }}][]" value="{{ $s }}" @checked(in_array($s, $picked[$class] ?? [], true))> {{ $s }}</label></div>@endforeach</div>
            </fieldset>
        @endforeach
    @endforeach
    <div class="d-flex justify-content-end gap-2 sticky-bottom bg-white py-3"><a href="{{ route('admin.teachers.edit', $teacher) }}" class="b gray3">Back</a><button class="b blue">Save</button></div>
</form>
@endsection
