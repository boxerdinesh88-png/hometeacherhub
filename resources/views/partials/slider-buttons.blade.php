<div class="d-flex align-items-center justify-content-center gap-3">
    <button type="button" class="btn btn-outline-success rounded-circle" data-move="-1" aria-label="Previous"><i class="bi bi-chevron-left"></i></button>
    <span><strong id="{{ $target }}-now">01</strong> / {{ sprintf('%02d', $count) }}</span>
    <button type="button" class="btn btn-outline-success rounded-circle" data-move="1" aria-label="Next"><i class="bi bi-chevron-right"></i></button>
</div>
<script>
    (function (box, bar) {
        var now = document.getElementById(box.id + '-now'), last = box.children.length - 1;
        function step() { return box.children.length > 1 ? box.children[1].offsetLeft - box.children[0].offsetLeft : 1; }
        // At the far right the last cards share the screen, so count that position as the last card.
        function at() { return box.scrollLeft > 0 && box.scrollLeft + box.clientWidth >= box.scrollWidth - 2 ? last : Math.round(box.scrollLeft / step()); }
        bar.querySelectorAll('[data-move]').forEach(function (b) {
            b.addEventListener('click', function () {
                var i = at(), move = Number(b.dataset.move);
                if (i === last && move > 0) box.scrollLeft = 0;             // after the last card, start again
                else if (i === 0 && move < 0) box.scrollLeft = box.scrollWidth;
                else box.scrollLeft += move * step();
            });
        });
        box.addEventListener('scroll', function () { now.textContent = String(at() + 1).padStart(2, '0'); });
    })(document.getElementById('{{ $target }}'), document.currentScript.previousElementSibling);
</script>
