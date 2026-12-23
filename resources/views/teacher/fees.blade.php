@extends('layouts.teacher')
@section('title', 'Fees Chart')
@section('heading', 'Fees Chart')
@section('subtitle', 'Current market fees for home tuition. Align your rates with these, factoring in experience, qualifications and locality.')
@section('content')
<div class="panel">
<div class="table-responsive"><table class="table small mb-0">
    <thead><tr><th>Course Category</th><th>Grade C Teacher<br><small>Exp. under 2 years</small></th><th>Grade B Teacher<br><small>Exp. 2–5 years</small></th><th>Grade A Teacher<br><small>Exp. 5+ years</small></th></tr></thead>
    <tbody>
        <tr><td>Nursery School</td><td>2,500–3,500/month*</td><td>3,000–4,000/month*</td><td>3,000–4,000/month*</td></tr>
        <tr><td>Class I–V</td><td>3,000–4,000/month*</td><td>3,500–5,000/month*</td><td>4,500–6,000/month*</td></tr>
        <tr><td>Class VI–VIII (All Subjects)</td><td>4,000–5,000/month</td><td>5,000–6,000/month</td><td>6,000–8,000/month</td></tr>
        <tr><td>Class VI–VIII (Particular Subject)</td><td>250–400/hour*</td><td>350–500/hour*</td><td>400–600/hour*</td></tr>
        <tr><td>Class IX–X (All Subjects)</td><td>5,000–6,000/month</td><td>6,000–7,000/month</td><td>7,000–8,000/month</td></tr>
        <tr><td>Class IX–X (Particular Subject)</td><td>300–400/hour</td><td>400–500/hour</td><td>500–700/hour</td></tr>
        <tr><td>Class XI–XII (Particular Subject)</td><td>400–500/hour</td><td>500–600/hour</td><td>600–800/hour</td></tr>
        <tr><td>Undergraduate / Postgraduate</td><td>500–600/hour</td><td>600–800/hour</td><td>700–1,000/hour</td></tr>
        <tr><td>Competitive Exams (UPSC, SSC, IIT JEE, NEET, CPT etc.)</td><td>500–600/hour</td><td>600–800/hour</td><td>700–1,000/hour</td></tr>
        <tr><td>Foreign Languages</td><td>400–500/hour</td><td>500–600/hour</td><td>600–800/hour</td></tr>
    </tbody>
</table></div>
<p class="small text-muted mt-3">* Per-month fees are based on 20–24 sessions per month. Fees vary by experience, qualifications, past results, locality and mutual agreement between teacher and parents.</p>
</div>
@endsection
