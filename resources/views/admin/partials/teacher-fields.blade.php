{{-- Fields shared by Create and Edit Teacher. $teacher may be a new Teacher; $wide = labels beside the inputs --}}
@php
    $fields = [
        ['first_name', 'First Name', 'text', true], ['last_name', 'Last Name', 'text', false], ['email', 'Email', 'email', true], ['password', 'Password', 'password', true],
        ['phone', 'Phone Number', 'text', true], ['gender', 'Gender', ['M' => 'M', 'F' => 'F', 'O' => 'O'], true], ['experience', 'Experience', 'number', true],
        ['expected_fees', 'Expected Fees', 'number', true], ['vehicle_owned', 'Vehicle Owned', 'yesno', true], ['location', 'Confirmed Location', 'text', false],
        ['teaching_mode', 'Teaching Modes', array_combine(\App\Models\Teacher::MODES, \App\Models\Teacher::MODES), true], ['date_of_birth', 'Date of Birth', 'date', false],
        ['alternate_contact', 'Alternate Contact', 'text', false], ['permanent_address', 'Permanent Address', 'text', false], ['current_address', 'Current Address', 'text', false],
        ['billing_address', 'Billing Address', 'text', false], ['qualifications', 'Qualifications', 'text', false],
    ];
@endphp
<div class="row gy-3 gx-lg-5">
@foreach($fields as [$name, $label, $type, $required])
    @continue($name === 'password' && $teacher->exists)
    @php($value = $name === 'password' ? '' : old($name, $name === 'date_of_birth' ? $teacher->date_of_birth?->format('Y-m-d') : $teacher->$name))
    <div class="{{ $teacher->exists ? 'col-lg-6' : 'col-12' }}"><div class="{{ $teacher->exists ? 'row g-1 align-items-center' : '' }}">
        <label class="form-label mb-1 {{ $teacher->exists ? 'col-sm-4' : '' }}" @if($type !== 'yesno') for="{{ $name }}" @endif>{{ $label }}</label>
        <div class="{{ $teacher->exists ? 'col-sm-8' : '' }}">
            @if($type === 'yesno')
                @foreach([1 => 'Yes', 0 => 'No'] as $v => $text)<div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="{{ $name }}" id="{{ $name.$v }}" value="{{ $v }}" @checked((int) $value === $v)><label class="form-check-label" for="{{ $name.$v }}">{{ $text }}</label></div>@endforeach
            @elseif(is_array($type))
                <select name="{{ $name }}" id="{{ $name }}" class="form-select">@foreach($type as $v => $text)<option value="{{ $v }}" @selected($value === $v)>{{ $text }}</option>@endforeach</select>
            @else
                <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" value="{{ $value }}" class="form-control @error($name) is-invalid @enderror" @required($required)
                    @if($type === 'number') min="0" step="{{ $name === 'expected_fees' ? '0.01' : '1' }}" @elseif($type === 'password') minlength="8" autocomplete="new-password" @endif>
            @endif
        </div>
    </div></div>
@endforeach
</div>
