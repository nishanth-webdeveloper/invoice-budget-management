<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use Illuminate\Http\Request;

class BudgetController extends Controller
{
    public function index()
    {
        $budgets = Budget::withSum('expenses', 'amount')->latest()->paginate(10);
        return view('budgets.index', compact('budgets'));
    }

    public function create() { return view('budgets.form'); }

    public function store(Request $request)
    {
        Budget::create($request->validate([
            'name' => 'required|string|max:120',
            'period_type' => 'required|in:Monthly,Yearly',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'amount' => 'required|numeric|gt:0',
        ]));
        return redirect()->route('budgets.index')->with('success', 'Budget created.');
    }

    public function edit(Budget $budget) { return view('budgets.form', compact('budget')); }

    public function update(Request $request, Budget $budget)
    {
        $budget->update($request->validate([
            'name' => 'required|string|max:120',
            'period_type' => 'required|in:Monthly,Yearly',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'amount' => 'required|numeric|gt:0',
        ]));
        return redirect()->route('budgets.index')->with('success', 'Budget updated.');
    }

    public function destroy(Budget $budget)
    {
        $budget->delete();
        return back()->with('success', 'Budget deleted.');
    }
}
