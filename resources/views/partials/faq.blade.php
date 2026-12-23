{{-- $items: [question, answer] pairs --}}
<div class="accordion" id="faq">
    @foreach($items as $i => [$q, $a])
        <div class="accordion-item">
            <h3 class="accordion-header"><button class="accordion-button {{ $i ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}">{{ $q }}</button></h3>
            <div id="faq{{ $i }}" class="accordion-collapse collapse {{ $i ? '' : 'show' }}" data-bs-parent="#faq"><div class="accordion-body text-muted">{{ $a }}</div></div>
        </div>
    @endforeach
</div>
