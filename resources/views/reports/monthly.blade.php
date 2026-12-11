@extends('layouts.app')
@section('title', 'Laporan Saldo Bulanan - KasHIMTI')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <h1 class="text-2xl font-bold">Laporan Saldo Bulanan ({{ $month }}/{{ $year }})</h1>
    <div class="flex gap-2">
        <form method="GET" class="flex gap-2">
            <input type="number" name="month" min="1" max="12" value="{{ $month }}" class="border rounded px-2 py-1 w-20">
            <input type="number" name="year" value="{{ $year }}" class="border rounded px-2 py-1 w-24">
            <button class="bg-slate-800 text-white px-3 py-1 rounded text-sm">Filter</button>
        </form>
        <a href="{{ route('reports.pdf', ['month' => $month, 'year' => $year]) }}" class="bg-rose-600 text-white px-3 py-1.5 rounded text-sm font-medium">Cetak PDF</a>
        <a href="{{ route('reports.excel', ['month' => $month, 'year' => $year]) }}" class="bg-emerald-600 text-white px-3 py-1.5 rounded text-sm font-medium">Ekspor Excel</a>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white p-4 rounded-xl border"><p class="text-xs text-slate-500">Saldo Awal</p><p class="text-lg font-bold">Rp {{ number_format($openingBalance, 0, ',', '.') }}</p></div>
    <div class="bg-white p-4 rounded-xl border"><p class="text-xs text-slate-500">Total Pemasukan</p><p class="text-lg font-bold text-emerald-700">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p></div>
    <div class="bg-white p-4 rounded-xl border"><p class="text-xs text-slate-500">Total Pengeluaran</p><p class="text-lg font-bold text-rose-700">Rp {{ number_format($totalExpense, 0, ',', '.') }}</p></div>
    <div class="bg-white p-4 rounded-xl border"><p class="text-xs text-slate-500">Saldo Akhir</p><p class="text-lg font-bold text-teal-700">Rp {{ number_format($closingBalance, 0, ',', '.') }}</p></div>
</div>

<div class="bg-white p-5 rounded-xl border mb-6">
    <h2 class="font-bold mb-3">Rincian Pengeluaran per Item &amp; Subtotal Kategori</h2>
    <table class="w-full text-sm mb-4">
        <thead class="bg-slate-100 text-left"><tr><th class="p-2">Tanggal</th><th class="p-2">Kategori</th><th class="p-2">Keterangan</th><th class="p-2 text-right">Nominal</th></tr></thead>
        <tbody>
            @foreach($expenses as $exp)
                <tr class="border-t"><td class="p-2">{{ $exp->expense_date->format('d/m/Y') }}</td><td class="p-2">{{ $exp->category->name }}</td><td class="p-2">{{ $exp->description }}</td><td class="p-2 text-right">Rp {{ number_format($exp->amount, 0, ',', '.') }}</td></tr>
            @endforeach
        </tbody>
    </table>
    <div class="text-sm space-y-1">
        @foreach($expenseSubtotals as $cat => $sub)
            <div>Subtotal <strong>{{ $cat }}</strong>: Rp {{ number_format($sub, 0, ',', '.') }}</div>
        @endforeach
    </div>
</div>
@endsection
