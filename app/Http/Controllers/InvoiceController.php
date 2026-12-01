<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class InvoiceController extends Controller
{
    private function type(Request $request): string
    {
        return str_contains($request->path(), 'sales-invoices') ? 'sales' : 'purchase';
    }

    public function index(Request $request)
    {
        $type = $this->type($request);
        $invoices = Invoice::where('type', $type)->latest()->paginate(10);
        return view('invoices.index', compact('invoices', 'type'));
    }

    public function create(Request $request)
    {
        $type = $this->type($request);
        return view('invoices.form', compact('type'));
    }

    public function store(Request $request)
    {
        $type = $this->type($request);
        $data = $this->validated($request);
        DB::transaction(function () use ($data, $type) {
            $invoice = Invoice::create($data + ['type' => $type]);
            foreach ($data['items'] as $item) {
                $invoice->items()->create($item + ['amount' => $item['quantity'] * $item['unit_price']]);
            }
        });
        return redirect()->route($type === 'sales' ? 'sales-invoices.index' : 'purchase-invoices.index')
            ->with('success', 'Invoice created successfully.');
    }

    public function edit(Request $request, Invoice $invoice)
    {
        $type = $this->type($request);
        abort_unless($invoice->type === $type, 404);
        $invoice->load('items');
        return view('invoices.form', compact('invoice', 'type'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $type = $this->type($request);
        abort_unless($invoice->type === $type, 404);
        $data = $this->validated($request);
        DB::transaction(function () use ($invoice, $data) {
            $invoice->update(collect($data)->except('items')->all());
            $invoice->items()->delete();
            foreach ($data['items'] as $item) {
                $invoice->items()->create($item + ['amount' => $item['quantity'] * $item['unit_price']]);
            }
        });
        return redirect()->route($type === 'sales' ? 'sales-invoices.index' : 'purchase-invoices.index')
            ->with('success', 'Invoice updated successfully.');
    }

    public function destroy(Request $request, Invoice $invoice)
    {
        $type = $this->type($request);
        abort_unless($invoice->type === $type, 404);
        $invoice->delete();
        return back()->with('success', 'Invoice deleted.');
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'invoice_number' => ['required', 'string', 'max:60'],
            'invoice_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:invoice_date'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'tax_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'status' => ['required', Rule::in(['Paid', 'Pending', 'Overdue'])],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0'],
        ]);

        $subtotal = collect($validated['items'])->sum(fn ($i) => $i['quantity'] * $i['unit_price']);
        $discount = (float) ($validated['discount'] ?? 0);
        $taxRate = (float) ($validated['tax_rate'] ?? 0);
        $taxable = max(0, $subtotal - $discount);
        $tax = round($taxable * $taxRate / 100, 2);

        return [
            'invoice_number' => $validated['invoice_number'],
            'invoice_date' => $validated['invoice_date'],
            'due_date' => $validated['due_date'],
            'discount' => $discount,
            'tax_rate' => $taxRate,
            'subtotal' => $subtotal,
            'tax_amount' => $tax,
            'total' => $taxable + $tax,
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
            'items' => $validated['items'],
        ];
    }
}
