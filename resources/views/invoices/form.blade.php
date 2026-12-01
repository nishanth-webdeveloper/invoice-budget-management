@extends('layouts.app')
@section('heading', (isset($invoice)?'Edit ':'Create ').ucfirst($type).' invoice')
@section('content')
<div class="panel"><form method="POST" action="{{ isset($invoice)?route($type==='sales'?'sales-invoices.update':'purchase-invoices.update',$invoice):route($type==='sales'?'sales-invoices.store':'purchase-invoices.store') }}">
@csrf @if(isset($invoice)) @method('PUT') @endif
<div class="row g-3">
<div class="col-md-4"><label class="form-label">Invoice number</label><input name="invoice_number" class="form-control" required value="{{ old('invoice_number',$invoice->invoice_number??'') }}"></div>
<div class="col-md-4"><label class="form-label">Invoice date</label><input type="date" name="invoice_date" class="form-control" required value="{{ old('invoice_date',isset($invoice)?$invoice->invoice_date->format('Y-m-d'):date('Y-m-d')) }}"></div>
<div class="col-md-4"><label class="form-label">Due date</label><input type="date" name="due_date" class="form-control" required value="{{ old('due_date',isset($invoice)?$invoice->due_date->format('Y-m-d'):date('Y-m-d',strtotime('+30 days'))) }}"></div>
<div class="col-md-4"><label class="form-label">Discount (₹)</label><input type="number" step="0.01" min="0" name="discount" class="form-control" value="{{ old('discount',$invoice->discount??0) }}"></div>
<div class="col-md-4"><label class="form-label">Tax rate (%)</label><input type="number" step="0.01" min="0" max="100" name="tax_rate" class="form-control" value="{{ old('tax_rate',$invoice->tax_rate??18) }}"></div>
<div class="col-md-4"><label class="form-label">Payment status</label><select name="status" class="form-select">@foreach(['Pending','Paid','Overdue'] as $status)<option @selected(old('status',$invoice->status??'Pending')===$status)>{{ $status }}</option>@endforeach</select></div>
</div>
<hr><h6 class="fw-bold">Invoice items</h6>
<div id="items">@php($items=old('items',isset($invoice)?$invoice->items->toArray():[['description'=>'','quantity'=>1,'unit_price'=>0]]))
@foreach($items as $i=>$item)<div class="row g-2 mb-2 item-row"><div class="col-md-6"><input name="items[{{ $i }}][description]" class="form-control" placeholder="Description" required value="{{ $item['description'] }}"></div><div class="col-md-2"><input name="items[{{ $i }}][quantity]" type="number" step="0.01" min="0.01" class="form-control" placeholder="Qty" required value="{{ $item['quantity'] }}"></div><div class="col-md-3"><input name="items[{{ $i }}][unit_price]" type="number" step="0.01" min="0" class="form-control" placeholder="Unit price" required value="{{ $item['unit_price'] }}"></div><div class="col-md-1"><button type="button" class="btn btn-outline-danger remove-row">×</button></div></div>@endforeach
</div>
<button type="button" id="add-row" class="btn btn-sm btn-outline-primary">+ Add item</button>
<div class="mt-3"><label class="form-label">Notes</label><textarea name="notes" class="form-control">{{ old('notes',$invoice->notes??'') }}</textarea></div>
<div class="mt-4"><button class="btn btn-primary">Save invoice</button> <a href="{{ route($type==='sales'?'sales-invoices.index':'purchase-invoices.index') }}" class="btn btn-light">Cancel</a></div>
</form></div>
<script>
let nextIndex = {{ count($items) }};
document.getElementById('add-row').addEventListener('click',()=>{const row=document.createElement('div');row.className='row g-2 mb-2 item-row';row.innerHTML=`<div class="col-md-6"><input name="items[${nextIndex}][description]" class="form-control" placeholder="Description" required></div><div class="col-md-2"><input name="items[${nextIndex}][quantity]" type="number" step="0.01" min="0.01" class="form-control" placeholder="Qty" value="1" required></div><div class="col-md-3"><input name="items[${nextIndex}][unit_price]" type="number" step="0.01" min="0" class="form-control" placeholder="Unit price" value="0" required></div><div class="col-md-1"><button type="button" class="btn btn-outline-danger remove-row">×</button></div>`;document.getElementById('items').appendChild(row);nextIndex++;});
document.addEventListener('click',e=>{if(e.target.classList.contains('remove-row')){if(document.querySelectorAll('.item-row').length>1)e.target.closest('.item-row').remove();}});
</script>
@endsection
