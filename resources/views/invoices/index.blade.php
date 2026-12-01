@extends('layouts.app')
@section('heading', ucfirst($type).' invoices')
@section('content')
<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3"><div><h5 class="fw-bold mb-1">{{ ucfirst($type) }} invoice list</h5><small class="text-secondary">Manage your {{ $type }} invoices</small></div>
    <a class="btn btn-primary" href="{{ route($type==='sales'?'sales-invoices.create':'purchase-invoices.create') }}">+ New invoice</a></div>
    <div class="table-responsive"><table class="table align-middle"><thead><tr><th>Invoice no.</th><th>Invoice date</th><th>Due date</th><th>Subtotal</th><th>Total</th><th>Status</th><th>Action</th></tr></thead><tbody>
    @forelse($invoices as $invoice)<tr><td class="fw-semibold">{{ $invoice->invoice_number }}</td><td>{{ $invoice->invoice_date->format('d M Y') }}</td><td>{{ $invoice->due_date->format('d M Y') }}</td><td>₹{{ number_format($invoice->subtotal,2) }}</td><td>₹{{ number_format($invoice->total,2) }}</td><td>{{ $invoice->status }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route($type==='sales'?'sales-invoices.edit':'purchase-invoices.edit',$invoice) }}">Edit</a>
    <form class="d-inline" method="POST" action="{{ route($type==='sales'?'sales-invoices.destroy':'purchase-invoices.destroy',$invoice) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this invoice?')">Delete</button></form></td></tr>
    @empty<tr><td colspan="7" class="text-center py-4 text-secondary">No invoices found.</td></tr>@endforelse
    </tbody></table></div>{{ $invoices->links() }}
</div>
@endsection
