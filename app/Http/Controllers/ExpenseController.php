<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Budget;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::with('budget')->latest()->paginate(10);
        return view('expenses.index', compact('expenses'));
    }

    public function create()
    {
        $budgets = Budget::all();
        return view('expenses.form', compact('budgets'));
    }

    public function store(Request $request)
    {
        Expense::create($request->validate([
            'budget_id' => 'nullable|exists:budgets,id',
            'title' => 'required|string|max:150',
            'category' => 'required|string|max:100',
            'expense_date' => 'required|date',
            'amount' => 'required|numeric|gt:0',
            'notes' => 'nullable|string',
        ]));
        return redirect()->route('expenses.index')->with('success', 'Expense added.');
    }

    public function edit(Expense $expense)
    {
        $budgets = Budget::all();
        return view('expenses.form', compact('expense', 'budgets'));
    }

    public function update(Request $request, Expense $expense)
    {
        $expense->update($request->validate([
            'budget_id' => 'nullable|exists:budgets,id',
            'title' => 'required|string|max:150',
            'category' => 'required|string|max:100',
            'expense_date' => 'required|date',
            'amount' => 'required|numeric|gt:0',
            'notes' => 'nullable|string',
        ]));
        return redirect()->route('expenses.index')->with('success', 'Expense updated.');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return back()->with('success', 'Expense deleted.');
    }
}
