<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Budget;
use App\Models\Expense;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    public function index()
    {
        $sales = Invoice::where('type', 'sales')->sum('total');
        $purchases = Invoice::where('type', 'purchase')->sum('total');
        $pending = Invoice::whereIn('status', ['Pending', 'Overdue'])->sum('total');
        $expenses = Expense::sum('amount');
        $recentInvoices = Invoice::latest()->take(6)->get();

        return view('dashboard', compact(
            'sales', 'purchases', 'pending', 'expenses', 'recentInvoices'
        ));
    }

    public function rates()
    {
        $response = Http::timeout(10)->get('https://open.er-api.com/v6/latest/USD');
        if (!$response->successful()) {
            return back()->with('error', 'Currency API is temporarily unavailable.');
        }

        $data = $response->json();
        return view('rates', [
            'base' => $data['base_code'] ?? 'USD',
            'rates' => collect($data['rates'] ?? [])->only(['INR', 'EUR', 'GBP', 'AED']),
            'updated' => $data['time_last_update_utc'] ?? 'Not available',
        ]);
    }
}
