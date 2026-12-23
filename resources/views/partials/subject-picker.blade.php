{{-- $picked: ['VII' => ['English', ...]] --}}
<style>
    .class-list, .subject-list { max-height: 400px; overflow-y: auto; }
    .class-list .nav-link { color: #334155; border-radius: 0; border-bottom: 1px solid #e5e7eb; text-align: left; }
    .class-list .nav-link.active { background: #eef2f6; color: #0f172a; font-weight: 600; }
    @media (max-width: 767.98px) { .class-list { max-height: 180px; } }
</style>
<div id="subject-picker">
<div class="row g-3">
    <div class="col-md-4"><div class="class-list nav flex-column flex-nowrap border rounded small" role="tablist" aria-orientation="vertical">
        @foreach(config('teaching') as $i => $row)
            @foreach($row['classes'] as $j => $class)
                <button type="button" class="nav-link d-flex justify-content-between {{ $i + $j === 0 ? 'active' : '' }}" data-bs-toggle="pill" data-bs-target="#class-{{ $i }}-{{ $j }}" role="tab" aria-controls="class-{{ $i }}-{{ $j }}" aria-selected="{{ $i + $j === 0 ? 'true' : 'false' }}">{{ $class }}<span class="badge text-bg-dark">{{ count($picked[$class] ?? []) ?: '' }}</span></button>
            @endforeach
        @endforeach
    </div></div>
    <div class="col-md-8"><div class="subject-list tab-content border rounded p-3 small h-100">
        @foreach(config('teaching') as $i => $row)
            @foreach($row['classes'] as $j => $class)
                <div class="tab-pane {{ $i + $j === 0 ? 'show active' : '' }}" id="class-{{ $i }}-{{ $j }}" role="tabpanel"><div class="row g-2">
                    @foreach($row['subjects'] as $subject)
                        <div class="col-sm-6"><label class="form-check mb-0"><input class="form-check-input" type="checkbox" name="class_subjects[{{ $class }}][]" value="{{ $subject }}" @checked(in_array($subject, $picked[$class] ?? [], true))> {{ $subject }}</label></div>
                    @endforeach
                </div></div>
            @endforeach
        @endforeach
    </div></div>
</div>
</div>
<script>
    // Badge beside each class = how many subjects are ticked in it.
    document.getElementById('subject-picker').addEventListener('change', e => {
        const pane = e.target.closest('.tab-pane');
        document.querySelector(`[data-bs-target="#${pane.id}"] .badge`).textContent = pane.querySelectorAll(':checked').length || '';
    });
</script>
