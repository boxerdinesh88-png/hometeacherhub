@extends('layouts.teacher')
@section('title', 'Applied Enquiries')
@section('heading', 'Applied Enquiries')
@section('subtitle', 'View the details of the enquiries you have interacted with')
@section('content')
<div class="panel p-0 mb-3"><div class="table-responsive">
<table class="table mb-0 align-middle">
    <thead><tr><th class="ps-4">Name</th><th>Phone</th><th>Date</th><th>Subject</th><th>Class</th></tr></thead>
    <tbody>
    @forelse($views as $v)
        <tr>
            <td class="ps-4">{{ $v->enquiry->student_name }}</td>
            <td><a href="tel:{{ $v->enquiry->phone }}">{{ $v->enquiry->phone }}</a></td>
            <td class="text-nowrap">{{ $v->created_at->format('d M Y') }}</td>
            <td>{{ $v->enquiry->subjects }}</td>
            <td>{{ $v->enquiry->grade }}</td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-secondary text-center py-4">No enquiries found</td></tr>
    @endforelse
    </tbody>
</table>
</div></div>
{{ $views->links() }}
@endsection
