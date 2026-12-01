@extends('layouts.app')
@section('title','Dashboard')
@section('heading','Financial overview')
@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="stat"><small>Total sales</small><h3>₹{{ number_format($sales,2) }}</h3><span class="text-success small">Sales invoices</span></div></div>
    <div class="col-md-3"><div class="stat"><small>Total purchases</small><h3>₹{{ number_format($purchases,2) }}</h3><span class="text-secondary small">Purchase invoices</span></div></div>
    <div class="col-md-3"><div class="stat"><small>Pending amount</small><h3>₹{{ number_format($pending,2) }}</h3><span class="text-warning small">Pending / overdue</span></div></div>
    <div class="col-md-3"><div class="stat"><small>Total expenses</small><h3>₹{{ number_format($expenses,2) }}</h3><span class="text-secondary small">Recorded expenses</span></div></div>
</div>
<div class="row g-3">
    <div class="col-lg-8"><div class="panel">
        <div class="d-flex justify-content-between mb-3"><h5 class="fw-bold">Recent invoices</h5><a href="{{ route('sales-invoices.index') }}">View all</a></div>
        <div class="table-responsive"><table class="table align-middle"><thead><tr><th>Invoice</th><th>Type</th><th>Date</th><th>Amount</th><th>Status</th></tr></thead><tbody>
        @forelse($recentInvoices as $invoice)<tr><td class="fw-semibold">{{ $invoice->invoice_number }}</td><td>{{ ucfirst($invoice->type) }}</td><td>{{ $invoice->invoice_date->format('d M Y') }}</td><td>₹{{ number_format($invoice->total,2) }}</td><td><span class="badge text-bg-{{ $invoice->status==='Paid'?'success':($invoice->status==='Overdue'?'danger':'warning') }}">{{ $invoice->status }}</span></td></tr>
        @empty<tr><td colspan="5" class="text-center text-secondary py-4">No invoices yet. Create your first invoice.</td></tr>@endforelse
        </tbody></table></div>
    </div></div>
    <div class="col-lg-4"><div class="panel h-100"><h5 class="fw-bold mb-3">Quick actions</h5>
        <a class="btn btn-primary w-100 mb-2" href="{{ route('sales-invoices.create') }}">+ Create sales invoice</a>
        <a class="btn btn-outline-primary w-100 mb-2" href="{{ route('purchase-invoices.create') }}">+ Add purchase invoice</a>
        <a class="btn btn-outline-secondary w-100 mb-2" href="{{ route('budgets.create') }}">+ Create budget</a>
        <a class="btn btn-outline-secondary w-100" href="{{ route('expenses.create') }}">+ Record expense</a>
    </div></div>
</div>
@endsection
