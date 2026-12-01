@extends('layouts.app')
@section('heading','Budget management')
@section('content')
<div class="panel"><div class="d-flex justify-content-between mb-3"><h5 class="fw-bold">Budgets</h5><a href="{{ route('budgets.create') }}" class="btn btn-primary">+ New budget</a></div>
<table class="table align-middle"><thead><tr><th>Name</th><th>Period</th><th>Dates</th><th>Budget</th><th>Spent</th><th>Remaining</th><th></th></tr></thead><tbody>
@forelse($budgets as $budget)@php($spent=(float)($budget->expenses_sum_amount??0))<tr><td>{{ $budget->name }}</td><td>{{ $budget->period_type }}</td><td>{{ $budget->start_date->format('d M Y') }} - {{ $budget->end_date->format('d M Y') }}</td><td>₹{{ number_format($budget->amount,2) }}</td><td>₹{{ number_format($spent,2) }}</td><td>₹{{ number_format($budget->amount-$spent,2) }}</td><td><a href="{{ route('budgets.edit',$budget) }}">Edit</a> <form class="d-inline" method="POST" action="{{ route('budgets.destroy',$budget) }}">@csrf @method('DELETE')<button class="btn btn-link text-danger">Delete</button></form></td></tr>@empty<tr><td colspan="7">No budgets created.</td></tr>@endforelse
</tbody></table>{{ $budgets->links() }}</div>
@endsection
