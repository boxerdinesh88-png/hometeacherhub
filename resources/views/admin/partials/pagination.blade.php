@if($paginator->hasPages())
<nav class="pager" aria-label="Pages">
    @if($paginator->onFirstPage())<span class="off">« First</span><span class="off">Previous</span>
    @else<a href="{{ $paginator->url(1) }}">« First</a><a href="{{ $paginator->previousPageUrl() }}" rel="prev">Previous</a>@endif
    @foreach($elements as $element)
        @if(is_string($element))<span class="dots">…</span>
        @else
            @foreach($element as $page => $url)
                @if($page === $paginator->currentPage())<span class="on" aria-current="page">{{ $page }}</span>@else<a href="{{ $url }}">{{ $page }}</a>@endif
            @endforeach
        @endif
    @endforeach
    @if($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}" rel="next">Next</a><a href="{{ $paginator->url($paginator->lastPage()) }}">Last »</a>
    @else<span class="off">Next</span><span class="off">Last »</span>@endif
</nav>
@endif
