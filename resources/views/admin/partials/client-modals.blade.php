{{-- One Follow Up popup and one Send Plan popup per page, filled by the button that opens them. $withPlan adds Plan and Amount. --}}
@can('my_clients.create')
@php($plans = \App\Models\Plan::where('is_active', true)->orderBy('price')->get())
<div class="modal fade" id="follow-up" tabindex="-1" aria-labelledby="follow-up-title" aria-hidden="true"><div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable"><div class="modal-content">
    <div class="modal-header"><h2 class="modal-title" id="follow-up-title">Add Follow Up<span data-who></span></h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
    <div class="modal-body">
        <form method="post">@csrf
            <div class="row g-3">
                @if($withPlan ?? false)
                    <div class="col-md-6"><label class="form-label s" for="fu-plan">Plan</label><select class="form-select" name="plan_id" id="fu-plan"><option value="">Select a plan</option>@foreach($plans as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</select></div>
                    <div class="col-md-6"><label class="form-label s" for="fu-amount">Amount</label><input type="number" step="0.01" min="0" class="form-control" name="amount" id="fu-amount"></div>
                @endif
                <div class="col-md-6"><label class="form-label s" for="fu-status">Status</label><select class="form-select" name="status" id="fu-status" required><option value="">Select status</option>@foreach(\App\Models\FollowUp::STATUSES as $s)<option>{{ $s }}</option>@endforeach</select></div>
                <div class="col-md-6"><label class="form-label s" for="fu-remarks">Remarks</label><textarea class="form-control" name="remarks" id="fu-remarks" rows="1" maxlength="2000"></textarea></div>
            </div>
            <div class="d-flex justify-content-end gap-2 mt-3"><button type="button" class="b sm gray2" data-bs-dismiss="modal">Cancel</button><button class="b sm blue fw-medium">Create Follow Up</button></div>
        </form>
        <hr><h3 class="h5">Follow-up History</h3><div data-history></div>
    </div>
</div></div></div>

<div class="modal fade" id="send-plan" tabindex="-1" aria-labelledby="send-plan-title" aria-hidden="true"><div class="modal-dialog modal-dialog-centered modal-dialog-scrollable"><form method="post" class="modal-content">@csrf
    <div class="modal-header"><h2 class="modal-title" id="send-plan-title">Send Plan<span data-who></span></h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
    <div class="modal-body">
        <p class="small text-secondary">Sending to: <strong class="text-dark" data-to></strong></p>
        <div class="offer-tabs mb-3">
            <input type="radio" name="offer" value="plan" id="offer-plan" checked><label for="offer-plan">Existing Plan</label>
            <input type="radio" name="offer" value="custom" id="offer-custom"><label for="offer-custom">Custom Offer</label>
        </div>
        <fieldset data-offer="plan"><legend class="form-label s">Select Plan</legend>
            @foreach($plans as $p)<label class="plan-pick"><input type="radio" name="plan_id" value="{{ $p->id }}" @checked($loop->first)><span><strong>{{ $p->name }}</strong><small>{{ $p->students }} Students • {{ $p->validity_days }} days • ₹{{ $p->price + 0 }}</small></span></label>@endforeach
        </fieldset>
        <fieldset data-offer="custom" hidden disabled>
            @foreach([['custom_plan_name', 'Plan Name', 'text', 'e.g. Bronze Plan Custom'], ['custom_leads', 'Number of Leads (Students)', 'number', 'e.g. 15'], ['custom_price', 'Price (INR)', 'number', 'e.g. 2500'], ['custom_days', 'Validity (Days)', 'number', 'e.g. 30']] as [$name, $label, $type, $ph])
                <div class="mb-3"><label class="form-label s" for="{{ $name }}">{{ $label }}</label><input type="{{ $type }}" @if($type === 'number') min="1" @else maxlength="100" @endif class="form-control" name="{{ $name }}" id="{{ $name }}" placeholder="{{ $ph }}" required></div>
            @endforeach
        </fieldset>
    </div>
    <div class="modal-footer bg-light"><button type="button" class="b sm gray2" data-bs-dismiss="modal">Cancel</button><button class="b sm purple fw-medium">Send Plan</button></div>
</form></div></div>
<style>
    .offer-tabs { display: flex; border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden; } .offer-tabs input { position: absolute; opacity: 0; } .offer-tabs label { flex: 1; padding: 8px 16px; text-align: center; font-size: 14px; font-weight: 500; cursor: pointer; }
    .offer-tabs input:checked + label { background: #9333ea; color: #fff; } .offer-tabs input:focus-visible + label { outline: 2px solid #1d4ed8; outline-offset: -3px; }
    .plan-pick { display: flex; gap: 12px; align-items: flex-start; border: 1px solid #e5e7eb; border-radius: 8px; padding: 12px; margin-bottom: 8px; cursor: pointer; } .plan-pick:has(:checked) { border-color: #a855f7; background: #faf5ff; } .plan-pick input { margin-top: 5px; } .plan-pick strong { display: block; font-weight: 500; } .plan-pick small { color: #6b7280; }
</style>
@push('scripts')
<script>
    ['follow-up', 'send-plan'].forEach(id => document.getElementById(id).addEventListener('show.bs.modal', async e => {
        const m = e.target, b = e.relatedTarget, history = m.querySelector('[data-history]');
        m.querySelector('form').reset(); m.querySelector('form').action = b.dataset.url;
        m.querySelector('[data-who]').textContent = ' - ' + b.dataset.name + ' (' + b.dataset.email + ')';
        if (!history) { m.querySelector('[data-to]').textContent = b.dataset.email; pickOffer(); return; }
        history.textContent = 'Loading…';
        try { const r = await fetch(b.dataset.url + '?history=1'); if (!r.ok) throw r; history.innerHTML = await r.text(); }
        catch { history.textContent = 'Could not load the history.'; }
    }));
    function pickOffer() {
        const on = document.querySelector('[name=offer]:checked').value;
        document.querySelectorAll('[data-offer]').forEach(f => f.hidden = f.disabled = f.dataset.offer !== on);
    }
    document.querySelectorAll('[name=offer]').forEach(i => i.addEventListener('change', pickOffer));
</script>
@endpush
@endcan
