{{-- Bar chart with one series. $title, $rows = [[label, number]], $prefix, $every = show every nth date label --}}
@php($max = max(1, collect($rows)->max(fn ($r) => $r[1])))
@php($top = collect($rows)->search(fn ($r) => $r[1] == $max))
<div class="card-w h-100">
    <h2 class="fs-5 mb-1">{{ $title }}</h2><div class="hint mb-3">{{ $sub }}</div>
    <div class="bars" role="img" aria-label="{{ $title }}. The numbers are in the table below.">
        @foreach($rows as $i => [$label, $n])
            <div class="bar-col" tabindex="0"><div class="bar-tip">{{ $label }}<strong>{{ $prefix ?? '' }}{{ number_format($n) }}</strong></div>
                <div class="bar-area">@if($i === $top && $n > 0)<span class="bar-top">{{ $prefix ?? '' }}{{ number_format($n) }}</span>@endif<div class="bar" style="height:{{ $n > 0 ? max(2, round($n / $max * 100)) : 0 }}%"></div></div>
                <div class="bar-label">{{ (count($rows) - 1 - $i) % ($every ?? 1) === 0 ? $label : "\u{00A0}" }}</div></div>
        @endforeach
    </div>
    <details class="hint mt-2"><summary>Show as table</summary><table class="table table-sm small mb-0 mt-2"><tbody>@foreach($rows as [$label, $n])<tr><th class="fw-normal" scope="row">{{ $label }}</th><td class="text-end">{{ $prefix ?? '' }}{{ number_format($n) }}</td></tr>@endforeach</tbody></table></details>
</div>
