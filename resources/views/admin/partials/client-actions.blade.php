{{-- Follow Up and Send Plan buttons for one teacher; the popups are in client-modals --}}
@php($data = 'data-name="'.e($t->fullName()).'" data-email="'.e($t->email).'" data-bs-toggle="modal"')
@can('my_clients.create')
    <button type="button" class="act y" {!! $data !!} data-bs-target="#follow-up" data-url="{{ route('admin.followups.store', $t) }}">Follow Up</button>
    <button type="button" class="act p" {!! $data !!} data-bs-target="#send-plan" data-url="{{ route('admin.teachers.send-plan', $t) }}">Send Plan</button>
@endcan
