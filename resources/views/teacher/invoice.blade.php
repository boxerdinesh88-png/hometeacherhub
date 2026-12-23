<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $t->id }}</title>
    {{-- DejaVu Sans ships with Dompdf and is the bundled font that has the ₹ sign --}}
    <style>
        body { font-family: "DejaVu Sans", sans-serif; font-size: 12px; color: #111; }
        h1 { font-size: 20px; margin: 0; } h2 { font-size: 16px; margin: 0 0 4px; }
        table { width: 100%; border-collapse: collapse; }
        .items { margin: 28px 0; } .items th, .items td { border-bottom: 1px solid #ccc; padding: 9px 4px; text-align: left; }
        .items .r, .r { text-align: right; } .muted { color: #555; font-size: 10px; }
    </style>
</head>
<body>
<table><tr><td><h1>Home Teachers Hub</h1></td><td class="r"><h2>Invoice #{{ $t->id }}</h2>{{ $t->updated_at->format('d M Y') }}</td></tr></table>
<p style="margin-top:36px"><strong>Billed to</strong><br>{{ $teacher->fullName() }}<br>{{ $t->email }}<br>{{ $teacher->phone }}@if($teacher->billing_address)<br>{{ $teacher->billing_address }}@endif</p>
<table class="items">
    <tr><th>Plan</th><th>Enquiries</th><th class="r">Amount</th></tr>
    <tr><td>{{ $t->plan_label }}</td><td>{{ $t->contact_limit ?? $t->plan?->students ?? '-' }}</td><td class="r">₹{{ number_format($t->amount, 2) }}</td></tr>
    <tr><th colspan="2">Total paid</th><th class="r">₹{{ number_format($t->amount, 2) }}</th></tr>
</table>
<p class="muted">Transaction ID: {{ $t->payment_id }}</p>
</body>
</html>
