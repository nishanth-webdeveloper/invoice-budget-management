@extends('layouts.app')
@section('heading',isset($budget)?'Edit budget':'Create budget')
@section('content')
<div class="panel"><form method="POST" action="{{ isset($budget)?route('budgets.update',$budget):route('budgets.store') }}">@csrf @if(isset($budget))@method('PUT')@endif
<div class="row g-3"><div class="col-md-6"><label class="form-label">Budget name</label><input class="form-control" name="name" required value="{{ old('name',$budget->name??'') }}"></div>
<div class="col-md-6"><label class="form-label">Period</label><select class="form-select" name="period_type"><option>Monthly</option><option @selected(old('period_type',$budget->period_type??'')==='Yearly')>Yearly</option></select></div>
<div class="col-md-4"><label class="form-label">Start date</label><input type="date" class="form-control" name="start_date" required value="{{ old('start_date',isset($budget)?$budget->start_date->format('Y-m-d'):'') }}"></div>
<div class="col-md-4"><label class="form-label">End date</label><input type="date" class="form-control" name="end_date" required value="{{ old('end_date',isset($budget)?$budget->end_date->format('Y-m-d'):'') }}"></div>
<div class="col-md-4"><label class="form-label">Amount (₹)</label><input type="number" step="0.01" min="0.01" class="form-control" name="amount" required value="{{ old('amount',$budget->amount??'') }}"></div></div>
<button class="btn btn-primary mt-4">Save budget</button></form></div>
@endsection
