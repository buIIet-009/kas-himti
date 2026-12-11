@extends('layouts.app')
@section('title', 'Dashboard Bendahara - KasHIMTI')
@section('content')
<h1 class="text-2xl font-bold text-slate-800 mb-6">Dashboard Bendahara / Admin</h1>

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-xs text-slate-500 uppercase">Saldo Kas Saat Ini</p>
        <p class="text-2xl font-bold text-teal-700 mt-1">Rp {{ number_format($saldoSaatIni, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-xs text-slate-500 uppercase">Total Kas Anggota</p>
        <p class="text-2xl font-bold text-emerald-700 mt-1">Rp {{ number_format($totalKasMasuk, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-xs text-slate-500 uppercase">Total Pengeluaran</p>
        <p class="text-2xl font-bold text-rose-700 mt-1">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <p class="text-xs text-slate-500 uppercase">Menunggu Verifikasi</p>
        <p class="text-2xl font-bold text-amber-600 mt-1">{{ $pendingPayments->count() }} Pembayaran</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <h2 class="font-bold text-lg mb-3">Pembayaran Menunggu Verifikasi</h2>
        <table class="w-full text-sm">
            <thead class="bg-slate-100 text-left">
                <tr><th class="p-2">Anggota</th><th class="p-2">Periode</th><th class="p-2">Metode</th><th class="p-2">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($pendingPayments as $pay)
                    <tr class="border-t">
                        <td class="p-2">{{ $pay->bill->user->name }}</td>
                        <td class="p-2">{{ $pay->bill->month }}/{{ $pay->bill->year }}</td>
                        <td class="p-2">{{ $pay->payment_method }}</td>
                        <td class="p-2"><a href="{{ route('payments.verify.index') }}" class="text-teal-700 font-semibold">Periksa</a></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-4 text-center text-slate-400">Tidak ada antrean verifikasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <h2 class="font-bold text-lg mb-3 text-rose-700">Deteksi Tunggakan Anggota</h2>
        <table class="w-full text-sm">
            <thead class="bg-slate-100 text-left">
                <tr><th class="p-2">Anggota</th><th class="p-2">Periode</th><th class="p-2">Nominal</th><th class="p-2">Status</th></tr>
            </thead>
            <tbody>
                @forelse($arrearsBills as $bill)
                    <tr class="border-t">
                        <td class="p-2">{{ $bill->user->name }}</td>
                        <td class="p-2">{{ $bill->month }}/{{ $bill->year }}</td>
                        <td class="p-2">Rp {{ number_format($bill->amount, 0, ',', '.') }}</td>
                        <td class="p-2"><span class="px-2 py-0.5 rounded text-xs bg-rose-100 text-rose-700">{{ $bill->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-4 text-center text-slate-400">Semua anggota lunas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
