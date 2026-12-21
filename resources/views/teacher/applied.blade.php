@extends('layouts.teacher')
@section('title', 'Applied Enquiries')
@section('content')
<div class="panel">
<table class="table mb-0">
    <thead><tr><th>Student Name</th><th>Phone Number</th><th>Class</th><th>Subjects</th><th>Budget</th><th>Viewed Date</th></tr></thead>
    <tbody>
    @forelse($views as $v)
        <tr>
            <td>{{ $v->enquiry->student_name }}</td>
            <td>{{ $v->enquiry->phone }}</td>
            <td>{{ $v->enquiry->grade }}</td>
            <td>{{ $v->enquiry->subjects }}</td>
            <td>{{ $v->enquiry->budget ?: '—' }}</td>
            <td>{{ $v->created_at->format('d M Y') }}</td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-muted">No applied enquiries yet.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="mt-3">{{ $views->links() }}</div>
@endsection
