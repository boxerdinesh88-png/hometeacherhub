@extends('layouts.admin')
@section('title', 'Plans')
@section('content')
<div class="panel">
<table class="table align-middle mb-0">
    <thead><tr><th>Plan</th><th>Students (leads)</th><th>Validity (days)</th><th>Price (₹)</th><th>Active</th><th></th></tr></thead>
    <tbody>
    @foreach($plans as $p)
        <tr>
            <form method="post" action="{{ route('admin.plans.update', $p) }}">
                @csrf @method('PUT')
                <td>{{ $p->name }}</td>
                <td><input type="number" name="students" value="{{ $p->students }}" class="form-control form-control-sm" style="width:100px"></td>
                <td><input type="number" name="validity_days" value="{{ $p->validity_days }}" class="form-control form-control-sm" style="width:100px"></td>
                <td><input type="number" step="0.01" name="price" value="{{ $p->price }}" class="form-control form-control-sm" style="width:120px"></td>
                <td><input type="checkbox" name="is_active" value="1" @checked($p->is_active)></td>
                <td><button class="btn btn-primary btn-sm">Save</button></td>
            </form>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endsection
