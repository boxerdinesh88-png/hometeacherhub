@extends('layouts.admin')
@section('title', 'Student Enquiries You Viewed')
@section('content')
<p class="hint">Opened by <a href="{{ route('admin.teachers.edit', $teacher) }}">{{ $teacher->fullName() }}</a></p>
<div class="card-w p-0 scroll-x"><table class="lt text-center">
    <thead><tr>@foreach(['#', 'Name', 'Email', 'Phone', 'Class', 'Subjects', 'Sessions/Month', 'Fees', 'Location', 'Gender', 'Teaching Mode', 'Viewed At'] as $h)<th class="text-center text-dark fw-bold" style="text-transform:none;font-size:14px;letter-spacing:0;background:#f3f4f6">{{ $h }}</th>@endforeach</tr></thead>
    <tbody>
    @forelse($views as $v)
        <tr><td>{{ $views->firstItem() + $loop->index }}</td><td>{{ $v->enquiry->student_name }}</td><td>{{ $v->enquiry->email ?: '—' }}</td><td>{{ $v->enquiry->phone }}</td><td>{{ $v->enquiry->grade }}</td><td>{{ $v->enquiry->subjects }}</td><td>{{ $v->enquiry->sessions_per_month ?: '—' }}</td><td>{{ $v->enquiry->budget ?: '—' }}</td><td>{{ $v->enquiry->location ?: '—' }}</td><td>{{ $v->enquiry->gender_required }}</td><td>{{ $v->enquiry->teaching_mode }}</td><td class="text-nowrap">{{ $v->created_at->format('M d, Y H:i') }}</td></tr>
    @empty<tr><td colspan="12">No logs found.</td></tr>@endforelse
    </tbody>
</table></div>
{{ $views->links('admin.partials.pagination') }}
@endsection
