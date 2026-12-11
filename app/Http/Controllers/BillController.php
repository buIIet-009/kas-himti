<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BillController extends Controller
{
    public function index(Request $request)
    {
        $query = Bill::with(['user', 'latestPayment']);

        if (! Auth::user()->isAdmin()) {
            $query->where('user_id', Auth::id());
        }

        if ($request->filled('month')) {
            $query->where('month', $request->integer('month'));
        }
        if ($request->filled('year')) {
            $query->where('year', $request->integer('year'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $bills = $query->orderByDesc('year')->orderByDesc('month')->paginate(20);

        return view('bills.index', compact('bills'));
    }
}
