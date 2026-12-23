@extends('layouts.admin')
@section('title', 'Recent Logins')
@section('content')
@include('admin.partials.search', ['placeholder' => 'Search by name, email or phone'])
<div class="scroll-x mt-4"><table class="gt">
    <thead><tr><th>Actions</th><th>#</th><th>Name</th><th>Email / Phone</th><th>Login Time</th></tr></thead>
    <tbody>
    @forelse($teachers as $t)
        <tr><td>@can('teachers.view')<a class="act" href="{{ route('admin.teachers.edit', $t) }}">View Teacher</a>@endcan</td><td>{{ $teachers->firstItem() + $loop->index }}</td><td>{{ $t->fullName() }}</td><td>{{ $t->email ?: $t->phone }}</td><td class="text-nowrap">{{ $t->last_login_at->format('M. j, Y, g:i a') }}</td></tr>
    @empty<tr><td colspan="5" class="text-center">No logins found.</td></tr>@endforelse
    </tbody>
</table></div>
{{ $teachers->links('admin.partials.pagination') }}
@endsection
