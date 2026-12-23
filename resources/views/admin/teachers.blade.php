@extends('layouts.admin')
@section('title', 'Teachers Management')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2">
    @include('admin.partials.search')
    @can('teachers.create')<a href="{{ route('admin.teachers.create') }}" class="b sq dark">Create</a>@endcan
</div>
<div class="scroll-x mt-4"><table class="gt">
    <thead><tr><th>Actions</th><th>Id</th><th>First Name</th><th>Email</th><th>Phone number</th><th>Address</th></tr></thead>
    <tbody>
    @forelse($teachers as $t)
        <tr>
            <td style="min-width:290px">@can('teachers.view')<a class="act" href="{{ route('admin.teachers.edit', $t) }}">View</a>@endcan @include('admin.partials.client-actions') @can('transactions.list')<a class="act k" href="{{ route('admin.teachers.transactions', $t) }}">Transaction</a>@endcan</td>
            <td>{{ $t->id }}</td><td>{{ $t->fullName() }}</td><td>{{ $t->email }}</td><td>{{ $t->phone }}</td><td>{{ $t->permanent_address ?: $t->location ?: 'Not specified' }}</td>
        </tr>
    @empty<tr><td colspan="6" class="text-center">No teachers found.</td></tr>@endforelse
    </tbody>
</table></div>
{{ $teachers->links('admin.partials.pagination') }}
@include('admin.partials.client-modals')
@endsection
