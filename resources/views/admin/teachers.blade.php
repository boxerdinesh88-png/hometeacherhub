@extends('layouts.admin')
@section('title', 'Teachers Management')
@section('content')
<div class="panel">
    <form class="d-flex gap-2 mb-3" method="get">
        <input name="q" value="{{ request('q') }}" class="form-control form-control-sm" style="max-width:320px" placeholder="Search...">
        <button class="btn btn-primary btn-sm">Search</button>
        <a href="{{ route('admin.teachers') }}" class="btn btn-secondary btn-sm">Reset</a>
    </form>
    <table class="table table-sm align-middle mb-0">
        <thead><tr><th>Actions</th><th>Id</th><th>First Name</th><th>Email</th><th>Phone Number</th><th>Address</th></tr></thead>
        <tbody>
        @foreach($teachers as $t)
            <tr>
                <td><a href="{{ route('admin.teachers.edit', $t) }}" class="text-primary">Edit</a></td>
                <td>{{ $t->id }}</td>
                <td>{{ $t->fullName() }}</td>
                <td>{{ $t->email }}</td>
                <td>{{ $t->phone }}</td>
                <td>{{ $t->location ?: 'Not specified' }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $teachers->links() }}</div>
@endsection
