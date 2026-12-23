@extends('layouts.admin')
@section('title', $previous ? 'Previous Enquiries' : 'Enquiries')
@section('content')
@if(! $previous && auth()->user()->can('enquiries.create'))<div class="text-end mb-3"><a href="{{ route('admin.enquiries.create') }}" class="b sq dark">Create</a></div>@endif
<div class="scroll-x"><table class="gt">
    <thead><tr><th>Actions</th><th>ID</th><th>Student</th><th>Class</th><th>Subjects</th><th>Views</th><th>Status</th>@if($previous)<th>Close Reason</th>@endif</tr></thead>
    <tbody>
    @forelse($enquiries as $e)
        <tr>
            <td class="text-nowrap">
                @can('enquiries.view')<a href="{{ route('admin.enquiries.edit', $e) }}" class="act">View</a>@endcan
                @can('enquiries.delete')<form method="post" action="{{ route('admin.enquiries.destroy', $e) }}" class="d-inline" data-confirm="Delete enquiry {{ $e->id }}? Teachers who opened it will lose it too.">@csrf @method('DELETE')<button class="act k">Delete</button></form>@endcan
                @can('enquiries.edit')
                    @if($previous)<form method="post" action="{{ route('admin.enquiries.repost', $e) }}" class="d-inline" data-confirm="Repost enquiry {{ $e->id }}? Matching teachers will get an email.">@csrf<button class="act g fw-semibold">Repost</button></form>
                    @else<form method="post" action="{{ route('admin.enquiries.close', $e) }}" class="d-inline" data-confirm="Mark enquiry {{ $e->id }} as closed?">@csrf<button class="act r">Mark Closed</button></form>@endif
                @endcan
            </td>
            <td>{{ $e->id }}</td><td>{{ $e->student_name }}</td><td>{{ $e->grade }}</td><td>{{ $e->subjects }}</td>
            <td>{{ $e->views_count }}/{{ \App\Models\Enquiry::MAX_VIEWS }}</td>
            <td><span class="pill box {{ $previous ? 'red' : 'green' }}">{{ $e->status }}</span></td>
            @if($previous)<td><span class="pill box {{ $e->close_reason === 'Teacher Limit Reached' ? 'orange' : '' }}">{{ $e->close_reason ?: '—' }}</span></td>@endif
        </tr>
    @empty<tr><td colspan="8" class="text-center">No enquiries found.</td></tr>@endforelse
    </tbody>
</table></div>
{{ $enquiries->links('admin.partials.pagination') }}
@endsection
