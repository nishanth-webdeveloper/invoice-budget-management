<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Expense;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $monthlySales = Invoice::where('type', 'sales')
            ->selectRaw("DATE_FORMAT(invoice_date, '%Y-%m') as month, SUM(total) as total")
            ->groupBy('month')->orderBy('month')->get();

        $monthlyExpenses = Expense::selectRaw("DATE_FORMAT(expense_date, '%Y-%m') as month, SUM(amount) as total")
            ->groupBy('month')->orderBy('month')->get();

        return view('reports.index', compact('monthlySales', 'monthlyExpenses'));
    }
}
