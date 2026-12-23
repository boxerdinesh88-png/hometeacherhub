@can('my_clients.create')
<div class="modal fade" id="send-enquiry" tabindex="-1" aria-labelledby="send-enquiry-title" aria-hidden="true"><div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable"><form method="post" action="{{ route('admin.teachers.send-enquiry', $teacher) }}" class="modal-content">@csrf
    <div class="modal-header"><h2 class="modal-title" id="send-enquiry-title">Send Manual Enquiry Email</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
    <div class="modal-body"><div class="row g-3">
        @foreach([['student_name', 'Student / Parent Name', 'e.g. Parent / Student', 1], ['subject', 'Subject', 'e.g. Mathematics', 1], ['class_name', 'Class', 'e.g. Class IX-X', 1], ['mode', 'Mode', '', 1], ['location', 'Location (optional)', 'e.g. Delhi', 0], ['budget', 'Budget', 'e.g. ₹3000/month', 1], ['urgency_line', 'Urgency Line (optional)', 'Matching with your teaching profile', 0]] as [$name, $label, $ph, $req])
            <div class="{{ $loop->last ? 'col-12' : 'col-md-6' }}"><label class="form-label s" for="se-{{ $name }}">{{ $label }}</label>
                @if($name === 'mode')<select class="form-select" name="mode" id="se-mode" required><option value="">Select mode</option>@foreach(['Online', 'Offline', 'Hybrid'] as $m)<option>{{ $m }}</option>@endforeach</select>
                @else<input class="form-control" name="{{ $name }}" id="se-{{ $name }}" placeholder="{{ $ph }}" maxlength="{{ in_array($name, ['class_name', 'budget']) ? 60 : 120 }}" @required($req)>@endif</div>
        @endforeach
    </div></div>
    <div class="modal-footer"><button type="button" class="b sm gray2" data-bs-dismiss="modal">Cancel</button><button class="b sm blue fw-medium">Send Email</button></div>
</form></div></div>
@endcan
