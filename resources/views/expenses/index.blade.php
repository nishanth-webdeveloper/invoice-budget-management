@extends('layouts.app')
@section('heading','Expense tracking')
@section('content')
<div class="panel"><div class="d-flex justify-content-between mb-3"><h5 class="fw-bold">Expenses</h5><a class="btn btn-primary" href="{{ route('expenses.create') }}">+ Add expense</a></div>
<table class="table"><thead><tr><th>Title</th><th>Category</th><th>Date</th><th>Budget</th><th>Amount</th><th></th></tr></thead><tbody>
@forelse($expenses as $expense)<tr><td>{{ $expense->title }}</td><td>{{ $expense->category }}</td><td>{{ $expense->expense_date->format('d M Y') }}</td><td>{{ $expense->budget->name??'—' }}</td><td>₹{{ number_format($expense->amount,2) }}</td><td><a href="{{ route('expenses.edit',$expense) }}">Edit</a> <form class="d-inline" method="POST" action="{{ route('expenses.destroy',$expense) }}">@csrf @method('DELETE')<button class="btn btn-link text-danger">Delete</button></form></td></tr>@empty<tr><td colspan="6">No expenses yet.</td></tr>@endforelse
</tbody></table>{{ $expenses->links() }}</div>
@endsection
