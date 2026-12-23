{{-- One signup field: $name, $label, $msg (error text), and optionally $type, $attrs, $options, $col, $hint, $rule, $optional --}}
@php($type ??= 'text')
<div class="{{ $col ?? 'col-12' }}" data-field="{{ $name }}" data-msg="{{ $msg }}" @isset($rule) data-rule="{{ $rule }}" @endisset>
    @if($type === 'radio')
        <fieldset><legend class="form-label fs-6">{{ $label }}</legend>
            @foreach($options as $value => $text)
                <div class="form-check form-check-inline"><input class="form-check-input" type="radio" name="{{ $name }}" id="{{ $name }}-{{ $value }}" value="{{ $value }}" aria-describedby="{{ $name }}-error" @checked(old($name) === (string) $value) required><label class="form-check-label" for="{{ $name }}-{{ $value }}">{{ $text }}</label></div>
            @endforeach
        </fieldset>
    @else
        <label class="form-label" for="{{ $name }}">{{ $label }}</label>
        @if($type === 'textarea')
            <textarea id="{{ $name }}" name="{{ $name }}" rows="2" maxlength="255" class="form-control" aria-describedby="{{ $name }}-error" required>{{ old($name) }}</textarea>
        @elseif($type === 'select')
            <select id="{{ $name }}" name="{{ $name }}" class="form-select" aria-describedby="{{ $name }}-error" required>@foreach($options as $o)<option @selected(old($name) === $o)>{{ $o }}</option>@endforeach</select>
        @else
            <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}" class="form-control" aria-describedby="{{ $name }}-error" {!! $attrs ?? '' !!}
                @if(! in_array($type, ['password', 'file'])) value="{{ old($name) }}" @endif @required(empty($optional))>
        @endif
        @isset($hint)<div class="form-text">{{ $hint }}</div>@endisset
    @endif
    <div class="text-danger small mt-1" id="{{ $name }}-error" data-error>@error($name){{ $message }}@enderror</div>
</div>
