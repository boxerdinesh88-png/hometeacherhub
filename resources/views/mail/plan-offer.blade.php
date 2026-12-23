Hello {!! $teacher->first_name !!},

We have a plan for you on {!! config('app.name') !!}.

Plan: {!! $name !!}
Student contacts: {!! $leads !!}
Validity: {!! $days !!} days
Price: Rs. {!! $price !!}

@if($custom)
This offer is saved in your account. See it and pay from here: {!! route('teacher.invoices') !!}
@else
Choose this plan here: {!! route('teacher.plans') !!}
@endif

{!! config('app.name') !!}
