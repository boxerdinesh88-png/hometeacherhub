{{-- $column = status field, $options = [value => label], $title, $all = text for "no status filter" or null, $reset = button text --}}
<form method="get" class="card-w line soft mb-4">
    <h2 class="fs-5 mb-3">{{ $title }}</h2>
    <div class="row g-3">
        <div class="col-md-6 col-xl-3"><label class="form-label s" for="f-status">{{ $statusLabel }}</label><select name="{{ $column }}" id="f-status" class="form-select">@if($all)<option value="">{{ $all }}</option>@endif @foreach($options as $o)<option value="{{ $o }}" @selected(request($column) === $o)>{{ $o }} ({{ $counts[$o] ?? 0 }})</option>@endforeach</select></div>
        <div class="col-md-6 col-xl-3"><label class="form-label s" for="f-date">Date Range</label><select name="date_filter" id="f-date" class="form-select">@foreach(['' => 'All Time', 'today' => 'Today', 'yesterday' => 'Yesterday', 'this_week' => 'This Week', 'this_month' => 'This Month', 'last_month' => 'Last Month', 'this_year' => 'This Year', 'custom' => 'Custom Range'] as $v => $l)<option value="{{ $v }}" @selected((string) request('date_filter') === $v)>{{ $l }}</option>@endforeach</select></div>
        <div class="col-6 col-xl"><label class="form-label s" for="f-min">Min Amount</label><input type="number" step="0.01" name="min_amount" id="f-min" value="{{ request('min_amount') }}" class="form-control" placeholder="₹0"></div>
        <div class="col-6 col-xl"><label class="form-label s" for="f-max">Max Amount</label><input type="number" step="0.01" name="max_amount" id="f-max" value="{{ request('max_amount') }}" class="form-control" placeholder="₹∞"></div>
        <div class="col-xl-3"><label class="form-label s" for="f-email">Email</label><input name="email" id="f-email" value="{{ request('email') }}" class="form-control" placeholder="Search email"></div>
        <div class="col-md-6 col-xl-3" data-custom><label class="form-label s" for="f-from">Start Date</label><input type="date" name="start_date" id="f-from" value="{{ request('start_date') }}" class="form-control"></div>
        <div class="col-md-6 col-xl-3" data-custom><label class="form-label s" for="f-to">End Date</label><input type="date" name="end_date" id="f-to" value="{{ request('end_date') }}" class="form-control"></div>
    </div>
    <div class="d-flex gap-2 mt-3"><button class="b sq blue">Apply Filters</button><a href="{{ url()->current() }}" class="b sq {{ $all ? 'gray6' : 'gray5' }}">{{ $all ? 'Clear Filters' : 'Reset' }}</a></div>
</form>
@push('scripts')
<script>
    const range = document.getElementById('f-date'), custom = () => document.querySelectorAll('[data-custom]').forEach(d => d.hidden = range.value !== 'custom');
    range.addEventListener('change', custom); custom();
</script>
@endpush
