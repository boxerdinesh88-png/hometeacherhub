{{-- $name, $title, $icon, $options (value => label), $filters. Choosing one reloads the list. --}}
<details class="card card-hth p-3 mb-3" open>
    <summary class="fw-bold"><i class="bi {{ $icon }} me-2 text-success"></i>{{ $title }}</summary>
    <div class="mt-2" style="max-height: 200px; overflow-y: auto">
        @foreach(['' => 'Any'] + $options as $value => $label)
            <div class="form-check ms-1">
                <input class="form-check-input" type="radio" name="{{ $name }}" value="{{ $value }}" id="{{ $name }}-{{ $loop->index }}" @checked(($filters[$name] ?? '') === (string) $value) onchange="this.form.submit()">
                <label class="form-check-label" for="{{ $name }}-{{ $loop->index }}">{{ $label }}</label>
            </div>
        @endforeach
    </div>
</details>
