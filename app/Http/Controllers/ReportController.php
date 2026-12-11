<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Expense;
use App\Models\OtherIncome;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function buildMonthlyData(int $month, int $year): array
    {
        $periodStart = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $periodEnd = $periodStart->copy()->endOfMonth();

        // Saldo Awal otomatis = akumulasi seluruh pemasukan sebelum bulan ini - seluruh pengeluaran sebelum bulan ini
        $prevPaidBills = Bill::where('status', Bill::STATUS_PAID)
            ->where(function ($q) use ($year, $month) {
                $q->where('year', '<', $year)
                  ->orWhere(fn ($q2) => $q2->where('year', $year)->where('month', '<', $month));
            })->sum('amount');

        $prevOtherIncome = OtherIncome::where('income_date', '<', $periodStart->toDateString())->sum('amount');
        $prevExpenses = Expense::where('expense_date', '<', $periodStart->toDateString())->sum('amount');
        $openingBalance = ($prevPaidBills + $prevOtherIncome) - $prevExpenses;

        // Pemasukan bulan berjalan
        $kasIncome = Bill::where('year', $year)->where('month', $month)
            ->where('status', Bill::STATUS_PAID)->sum('amount');
        $otherIncomes = OtherIncome::whereBetween('income_date', [$periodStart->toDateString(), $periodEnd->toDateString()])->get();
        $otherIncomeTotal = $otherIncomes->sum('amount');
        $totalIncome = $kasIncome + $otherIncomeTotal;

        // Pengeluaran bulan berjalan (per item & subtotal per kategori)
        $expenses = Expense::with('category')
            ->whereBetween('expense_date', [$periodStart->toDateString(), $periodEnd->toDateString()])
            ->orderBy('expense_date')
            ->get();

        $expenseSubtotals = $expenses->groupBy(fn ($e) => $e->category->name ?? 'Lainnya')
            ->map(fn ($items) => $items->sum('amount'));

        $totalExpense = $expenses->sum('amount');
        $closingBalance = $openingBalance + $totalIncome - $totalExpense;

        // Daftar anggota lunas & menunggak pada bulan tersebut
        $bills = Bill::with('user')->where('year', $year)->where('month', $month)->get();
        $paidMembers = $bills->where('status', Bill::STATUS_PAID);
        $unpaidMembers = $bills->where('status', '!=', Bill::STATUS_PAID);

        return compact(
            'month', 'year', 'periodStart',
            'openingBalance', 'kasIncome', 'otherIncomes', 'otherIncomeTotal',
            'totalIncome', 'expenses', 'expenseSubtotals', 'totalExpense',
            'closingBalance', 'paidMembers', 'unpaidMembers'
        );
    }

    public function monthly(Request $request)
    {
        $month = $request->integer('month', (int) now()->month);
        $year = $request->integer('year', (int) now()->year);
        $data = $this->buildMonthlyData($month, $year);

        return view('reports.monthly', $data);
    }

    public function exportPdf(Request $request)
    {
        $month = $request->integer('month', (int) now()->month);
        $year = $request->integer('year', (int) now()->year);
        $data = $this->buildMonthlyData($month, $year);

        $pdf = Pdf::loadView('reports.pdf', $data)->setPaper('a4', 'portrait');
        return $pdf->download("Laporan_Kas_HIMTI_{$year}_{$month}.pdf");
    }

    public function exportExcel(Request $request)
    {
        $month = $request->integer('month', (int) now()->month);
        $year = $request->integer('year', (int) now()->year);
        $data = $this->buildMonthlyData($month, $year);
        $html = view('reports.pdf', $data)->render();

        return response()->streamDownload(function () use ($html) {
            echo $html;
        }, "Laporan_Kas_HIMTI_{$year}_{$month}.xls", [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
        ]);
    }
}
