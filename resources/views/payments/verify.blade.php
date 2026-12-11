@extends('layouts.app')
@section('title', 'Verifikasi Pembayaran - KasHIMTI')
@section('content')
<h1 class="text-2xl font-bold mb-4">Verifikasi Pembayaran Anggota</h1>
<div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-slate-100 text-left">
            <tr><th class="p-2">Anggota</th><th class="p-2">Periode</th><th class="p-2">Metode</th><th class="p-2">Bukti</th><th class="p-2">Status</th><th class="p-2">Aksi</th></tr>
        </thead>
        <tbody>
            @foreach($payments as $pay)
                <tr class="border-t">
                    <td class="p-2">{{ $pay->bill->user->name }}</td>
                    <td class="p-2">{{ $pay->bill->month }}/{{ $pay->bill->year }}</td>
                    <td class="p-2">{{ $pay->payment_method }}</td>
                    <td class="p-2"><a href="{{ asset('storage/' . $pay->proof_path) }}" target="_blank" class="text-teal-700 underline">Lihat Bukti</a></td>
                    <td class="p-2">{{ $pay->verification_status }}</td>
                    <td class="p-2 flex gap-2">
                        @if($pay->verification_status === 'Menunggu verifikasi')
                            <form action="{{ route('payments.approve', $pay) }}" method="POST">@csrf<button class="bg-emerald-600 text-white px-2.5 py-1 rounded text-xs">Setujui (Lunas)</button></form>
                            <form action="{{ route('payments.reject', $pay) }}" method="POST">@csrf<button class="bg-rose-600 text-white px-2.5 py-1 rounded text-xs">Tolak</button></form>
                        @else
                            <span class="text-slate-400 text-xs">Selesai</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
