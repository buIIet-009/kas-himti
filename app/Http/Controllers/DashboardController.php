<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Expense;
use App\Models\OtherIncome;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $now = Carbon::now();
        $month = (int) $now->month;
        $year = (int) $now->year;

        if ($user->isAdmin()) {
            $totalKasMasuk = Bill::where('status', Bill::STATUS_PAID)->sum('amount');
            $totalPemasukanLain = OtherIncome::sum('amount');
            $totalPengeluaran = Expense::sum('amount');
            $saldoSaatIni = ($totalKasMasuk + $totalPemasukanLain) - $totalPengeluaran;

            $pendingPayments = Payment::with(['bill.user'])
                ->where('verification_status', 'Menunggu verifikasi')
                ->latest()
                ->get();

            $arrearsBills = Bill::with('user')
                ->where('status', '!=', Bill::STATUS_PAID)
                ->where(function ($q) use ($year, $month) {
                    $q->where('year', '<', $year)
                      ->orWhere(fn ($q2) => $q2->where('year', $year)->where('month', '<=', $month));
                })
                ->orderBy('year')
                ->orderBy('month')
                ->get();

            $activeMembersCount = User::where('role', 'member')->where('is_active', true)->count();

            return view('dashboard.admin', compact(
                'saldoSaatIni',
                'totalKasMasuk',
                'totalPemasukanLain',
                'totalPengeluaran',
                'pendingPayments',
                'arrearsBills',
                'activeMembersCount',
                'month',
                'year'
            ));
        }

        // Dashboard Anggota: deteksi tagihan bulan ini & tunggakan bulan sebelumnya
        $currentBills = Bill::with('latestPayment')
            ->where('user_id', $user->id)
            ->where('month', $month)
            ->where('year', $year)
            ->get();

        $arrears = Bill::with('latestPayment')
            ->where('user_id', $user->id)
            ->where('status', '!=', Bill::STATUS_PAID)
            ->where(function ($q) use ($year, $month) {
                $q->where('year', '<', $year)
                  ->orWhere(fn ($q2) => $q2->where('year', $year)->where('month', '<', $month));
            })
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $allBills = Bill::with('latestPayment')
            ->where('user_id', $user->id)
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->get();

        return view('dashboard.member', compact('currentBills', 'arrears', 'allBills', 'month', 'year'));
    }
}
