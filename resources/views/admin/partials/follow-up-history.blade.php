@forelse($followUps as $f)
    <div class="border-bottom py-2 small">
        <div class="d-flex justify-content-between gap-2">@include('admin.partials.status', ['status' => $f->status])<span class="hint">{{ $f->created_at->format('M d, Y H:i') }}</span></div>
        <div class="mt-1" style="white-space:pre-line;overflow-wrap:anywhere">{{ $f->remarks ?: '—' }}</div>
        <div class="hint">{{ $f->staff?->name ?? '—' }}@if($f->plan) · {{ $f->plan->name }}@endif @if($f->amount) · ₹{{ number_format($f->amount, 2) }}@endif</div>
    </div>
@empty<p class="hint text-center py-4 mb-0">No follow-ups yet.</p>@endforelse
