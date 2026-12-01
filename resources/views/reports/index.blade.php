@extends('layouts.app')
@section('heading','Reports & analytics')
@section('content')
<div class="row g-3"><div class="col-lg-6"><div class="panel"><h5 class="fw-bold">Monthly sales</h5><table class="table"><thead><tr><th>Month</th><th>Total sales</th></tr></thead><tbody>@forelse($monthlySales as $row)<tr><td>{{ $row->month }}</td><td>₹{{ number_format($row->total,2) }}</td></tr>@empty<tr><td colspan="2">No sales data available.</td></tr>@endforelse</tbody></table></div></div>
<div class="col-lg-6"><div class="panel"><h5 class="fw-bold">Monthly expenses</h5><table class="table"><thead><tr><th>Month</th><th>Total expenses</th></tr></thead><tbody>@forelse($monthlyExpenses as $row)<tr><td>{{ $row->month }}</td><td>₹{{ number_format($row->total,2) }}</td></tr>@empty<tr><td colspan="2">No expense data available.</td></tr>@endforelse</tbody></table></div></div></div>
@endsection
