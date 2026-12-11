<?php

namespace App\Http\Controllers;

use App\Models\OtherIncome;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OtherIncomeController extends Controller
{
    public function index()
    {
        $incomes = OtherIncome::with('recorder')->orderByDesc('income_date')->paginate(15);
        return view('other_incomes.index', compact('incomes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'income_date' => ['required', 'date'],
            'source_name' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'integer', 'min:1000'],
        ]);

        OtherIncome::create([
            ...$data,
            'recorded_by' => Auth::id(),
        ]);

        return back()->with('success', 'Pemasukan lain berhasil dicatat.');
    }

    public function destroy(OtherIncome $otherIncome)
    {
        $otherIncome->delete();
        return back()->with('success', 'Data pemasukan dihapus.');
    }
}
