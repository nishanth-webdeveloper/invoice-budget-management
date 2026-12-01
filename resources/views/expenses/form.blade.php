@extends('layouts.app')
@section('heading',isset($expense)?'Edit expense':'Add expense')
@section('content')
<div class="panel"><form method="POST" action="{{ isset($expense)?route('expenses.update',$expense):route('expenses.store') }}">@csrf @if(isset($expense))@method('PUT')@endif
<div class="row g-3"><div class="col-md-6"><label class="form-label">Expense title</label><input class="form-control" name="title" required value="{{ old('title',$expense->title??'') }}"></div>
<div class="col-md-6"><label class="form-label">Category</label><input class="form-control" name="category" required value="{{ old('category',$expense->category??'') }}"></div>
<div class="col-md-4"><label class="form-label">Date</label><input type="date" class="form-control" name="expense_date" required value="{{ old('expense_date',isset($expense)?$expense->expense_date->format('Y-m-d'):date('Y-m-d')) }}"></div>
<div class="col-md-4"><label class="form-label">Amount (₹)</label><input type="number" min="0.01" step="0.01" class="form-control" name="amount" required value="{{ old('amount',$expense->amount??'') }}"></div>
<div class="col-md-4"><label class="form-label">Budget</label><select class="form-select" name="budget_id"><option value="">No budget</option>@foreach($budgets as $budget)<option value="{{ $budget->id }}" @selected(old('budget_id',$expense->budget_id??'')==$budget->id)>{{ $budget->name }}</option>@endforeach</select></div>
<div class="col-12"><label class="form-label">Notes</label><textarea class="form-control" name="notes">{{ old('notes',$expense->notes??'') }}</textarea></div></div>
<button class="btn btn-primary mt-4">Save expense</button></form></div>
@endsection
