<form method="get" class="searchbar" role="search">
    <input name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ $placeholder ?? 'Search...' }}" aria-label="Search">
    @if($statuses ?? [])<select name="status" class="form-select" aria-label="Status"><option value="">All Statuses</option>@foreach($statuses as $s)<option @selected(request('status') === $s)>{{ $s }}</option>@endforeach</select>@endif
    <button class="b sq blue">Search</button><a href="{{ url()->current() }}" class="b sq gray6">Reset</a>
</form>
