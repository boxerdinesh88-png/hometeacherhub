@extends('layouts.admin')
@section('title', 'Follow Up Management')
@section('header', 'Welcome')
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h2 class="h4 fw-bold mb-0">{{ $teacher->fullName() }} - Follow Up Management</h2>
    @can('my_clients.create')<button type="button" class="b cyan" data-bs-toggle="modal" data-bs-target="#send-enquiry">Send Manual Enquiry Email</button>@endcan
</div>
{{-- The same form adds a follow-up, or edits the row whose Edit button was pressed. --}}
@canany(['my_clients.create', 'my_clients.edit'])
<form method="post" action="{{ route('admin.followups.store', $teacher) }}" class="card-w" id="fu-form">@csrf
    <input type="hidden" name="_method" value="POST">
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label s" for="status">Status</label><select class="form-select" name="status" id="status" required><option value="">Select status</option>@foreach(\App\Models\FollowUp::STATUSES as $s)<option>{{ $s }}</option>@endforeach</select></div>
        <div class="col-md-6"><label class="form-label s" for="employee">Employee Name</label><input class="form-control" id="employee" value="{{ auth()->user()->name }}" readonly></div>
        <div class="col-12"><label class="form-label s" for="remarks">Remarks</label><textarea class="form-control" name="remarks" id="remarks" rows="1" maxlength="2000"></textarea></div>
    </div>
    <div class="d-flex justify-content-end gap-2 mt-3"><a href="{{ route('admin.followups', $teacher) }}" class="b sq sm gray5">Cancel</a><button class="b sq sm blue" id="fu-save" @cannot('my_clients.create') hidden @endcannot>Create</button></div>
</form>
@endcanany
<div class="card-w mt-3 p-3 scroll-x"><table class="lt">
    <thead><tr><th>Actions</th><th>Status</th><th>Employee</th><th>Remarks</th><th>Created Time</th><th>Last Updated</th></tr></thead>
    <tbody>
    @foreach($followUps as $f)
        <tr>
            <td class="text-nowrap">
                @can('my_clients.edit')<button type="button" class="act" data-edit="{{ route('admin.followups.update', $f) }}" data-status="{{ $f->status }}" data-remarks="{{ $f->remarks }}" data-staff="{{ $f->staff?->name }}">Edit</button>@endcan
                @can('my_clients.delete')<form method="post" action="{{ route('admin.followups.destroy', $f) }}" class="d-inline" data-confirm="Delete this follow up?">@csrf @method('DELETE')<button class="act r">Delete</button></form>@endcan
            </td>
            <td>@include('admin.partials.status', ['status' => $f->status])</td><td>{{ $f->staff?->name ?? '—' }}</td><td style="white-space:pre-line;overflow-wrap:anywhere">{{ $f->remarks ?: '—' }}</td><td class="text-nowrap">{{ $f->created_at->format('M d, Y H:i') }}</td><td class="text-nowrap">{{ $f->updated_at->format('M d, Y H:i') }}</td>
        </tr>
    @endforeach
    </tbody>
</table></div>
@include('admin.partials.enquiry-modal')
@push('scripts')
<script>
    document.querySelectorAll('[data-edit]').forEach(b => b.addEventListener('click', () => {
        const f = document.getElementById('fu-form'), save = document.getElementById('fu-save');
        f.action = b.dataset.edit; f.elements._method.value = 'PUT'; f.elements.status.value = b.dataset.status; f.elements.remarks.value = b.dataset.remarks;
        document.getElementById('employee').value = b.dataset.staff; save.textContent = 'Update'; save.hidden = false; f.elements.status.focus();
    }));
</script>
@endpush
@endsection
