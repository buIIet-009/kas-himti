@extends('layouts.app')
@section('title', 'Dashboard Anggota - KasHIMTI')
@section('content')
<h1 class="text-2xl font-bold text-slate-800 mb-4">Dashboard Anggota — {{ auth()->user()->name }}</h1>

@if($arrears->count() > 0)
<div class="mb-6 bg-rose-50 border border-rose-300 rounded-xl p-4">
    <h2 class="font-bold text-rose-800 mb-2">Peringatan Tunggakan Bulan Sebelumnya ({{ $arrears->count() }} Tagihan)</h2>
    <ul class="space-y-2 text-sm">
        @foreach($arrears as $item)
            <li class="flex items-center justify-between bg-white p-3 rounded border border-rose-200">
                <span>Kas Bulan {{ $item->month }}/{{ $item->year }} — <strong>Rp {{ number_format($item->amount, 0, ',', '.') }}</strong> ({{ $item->status }})</span>
                @if($item->status === 'Belum bayar')
                    <a href="{{ route('payments.create', $item) }}" class="bg-teal-700 text-white px-3 py-1 rounded text-xs font-semibold">Bayar Sekarang</a>
                @endif
            </li>
        @endforeach
    </ul>
</div>
@endif

<div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
    <h2 class="font-bold text-lg mb-3">Riwayat & Tagihan Kas Saya</h2>
    <table class="w-full text-sm">
        <thead class="bg-slate-100 text-left">
            <tr><th class="p-2">Periode</th><th class="p-2">Nominal</th><th class="p-2">Status</th><th class="p-2">Metode</th><th class="p-2">Aksi</th></tr>
        </thead>
        <tbody>
            @foreach($allBills as $bill)
                <tr class="border-t">
                    <td class="p-2">{{ $bill->month }}/{{ $bill->year }}</td>
                    <td class="p-2">Rp {{ number_format($bill->amount, 0, ',', '.') }}</td>
                    <td class="p-2">
                        <span class="px-2 py-0.5 rounded text-xs {{ $bill->status === 'Lunas' ? 'bg-emerald-100 text-emerald-700' : ($bill->status === 'Menunggu verifikasi' ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700') }}">
                            {{ $bill->status }}
                        </span>
                    </td>
                    <td class="p-2">{{ $bill->latestPayment?->payment_method ?? '-' }}</td>
                    <td class="p-2">
                        @if($bill->status === 'Belum bayar')
                            <a href="{{ route('payments.create', $bill) }}" class="text-teal-700 font-semibold">Upload Bukti Bayar</a>
                        @else
                            <span class="text-slate-400">-</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
