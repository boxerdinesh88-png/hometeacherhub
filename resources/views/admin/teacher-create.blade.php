@extends('layouts.admin')
@section('title', 'Create Teacher')
@section('content')
<form method="post" action="{{ route('admin.teachers.store') }}" class="card-w">@csrf
    <h2 class="mb-3">Create Teacher</h2>
    @include('admin.partials.teacher-fields', ['teacher' => new \App\Models\Teacher(['gender' => 'M', 'vehicle_owned' => false])])
    <div class="d-flex justify-content-end gap-2 mt-4"><a href="{{ route('admin.teachers') }}" class="b gray3">Cancel</a><button class="b blue">Create</button></div>
</form>
@endsection
