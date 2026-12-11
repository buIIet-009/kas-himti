@extends('layouts.app')
@section('title', 'Daftar Tagihan Kas - KasHIMTI')
@section('content')
<h1 class="text-2xl font-bold mb-4">Daftar Tagihan Kas</h1>
<div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
    <table class="w-full text-sm">
        <thead class="bg-slate-100 text-left"><tr><th class="p-2">Anggota</th><th class="p-2">Periode</th><th class="p-2">Nominal</th><th class="p-2">Status</th></tr></thead>
        <tbody>
            @foreach($bills as $bill)
                <tr class="border-t"><td class="p-2">{{ $bill->user->name }}</td><td class="p-2">{{ $bill->month }}/{{ $bill->year }}</td><td class="p-2">Rp {{ number_format($bill->amount, 0, ',', '.') }}</td><td class="p-2">{{ $bill->status }}</td></tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
