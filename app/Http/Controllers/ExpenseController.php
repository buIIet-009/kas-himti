<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    public function index()
    {
        $categories = ExpenseCategory::orderBy('name')->get();
        $expenses = Expense::with(['category', 'recorder'])->orderByDesc('expense_date')->paginate(15);
        return view('expenses.index', compact('categories', 'expenses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'expense_date' => ['required', 'date'],
            'expense_category_id' => ['required', 'exists:expense_categories,id'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'integer', 'min:500'],
            'receipt' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $path = $request->file('receipt')->store('nota_pengeluaran', 'public');

        Expense::create([
            'expense_date' => $data['expense_date'],
            'expense_category_id' => $data['expense_category_id'],
            'description' => $data['description'],
            'amount' => $data['amount'],
            'receipt_path' => $path,
            'recorded_by' => Auth::id(),
        ]);

        return back()->with('success', 'Rincian pengeluaran dan bukti nota berhasil disimpan.');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return back()->with('success', 'Item pengeluaran dihapus.');
    }
}
