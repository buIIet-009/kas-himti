@extends('layouts.app')
@section('title', 'Pemasukan Lain - KasHIMTI')
@section('content')
<h1 class="text-2xl font-bold mb-4">Pemasukan Lain (Non-Kas Anggota)</h1>
<div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
    <table class="w-full text-sm">
        <thead class="bg-slate-100 text-left"><tr><th class="p-2">Tanggal</th><th class="p-2">Sumber</th><th class="p-2">Keterangan</th><th class="p-2">Nominal</th></tr></thead>
        <tbody>
            @foreach($incomes as $inc)
                <tr class="border-t"><td class="p-2">{{ $inc->income_date->format('d/m/Y') }}</td><td class="p-2">{{ $inc->source_name }}</td><td class="p-2">{{ $inc->description }}</td><td class="p-2">Rp {{ number_format($inc->amount, 0, ',', '.') }}</td></tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
