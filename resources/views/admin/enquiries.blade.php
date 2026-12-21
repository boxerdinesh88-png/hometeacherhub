@extends('layouts.admin')
@section('title', 'Enquiries')
@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.enquiries.create') }}" class="btn btn-dark btn-sm">Create</a>
</div>
<div class="panel">
<table class="table table-sm align-middle mb-0">
    <thead><tr><th>Actions</th><th>ID</th><th>Student</th><th>Class</th><th>Subjects</th><th>Views</th><th>Status</th></tr></thead>
    <tbody>
    @foreach($enquiries as $e)
        <tr>
            <td class="text-nowrap">
                <a href="{{ route('admin.enquiries.edit', $e) }}" class="text-primary">Edit</a>
                <form method="post" action="{{ route('admin.enquiries.destroy', $e) }}" class="d-inline"
                      onsubmit="return confirm('Delete this enquiry?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-link btn-sm text-danger p-0 ms-2">Delete</button>
                </form>
            </td>
            <td>{{ $e->id }}</td>
            <td>{{ $e->student_name }}</td>
            <td>{{ $e->grade }}</td>
            <td>{{ $e->subjects }}</td>
            <td>{{ $e->views_count }}/{{ \App\Models\Enquiry::MAX_VIEWS }}</td>
            <td><span class="badge {{ $e->status === 'Open' ? 'bg-success' : 'bg-secondary' }}">{{ $e->status }}</span>
                @if($e->close_reason)<small class="text-muted">{{ $e->close_reason }}</small>@endif</td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
<div class="mt-3">{{ $enquiries->links() }}</div>
@endsection
