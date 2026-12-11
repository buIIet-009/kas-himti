@extends('layouts.app')
@section('title', 'Rincian Pengeluaran - KasHIMTI')
@section('content')
<h1 class="text-2xl font-bold mb-4">Rincian Pengeluaran & Bukti Nota</h1>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <h2 class="font-bold mb-3">Catat Pengeluaran Baru</h2>
        <form action="{{ route('expenses.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <div><label class="text-sm">Tanggal</label><input type="date" name="expense_date" required class="w-full border rounded px-3 py-2"></div>
            <div>
                <label class="text-sm">Kategori</label>
                <select name="expense_category_id" required class="w-full border rounded px-3 py-2">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div><label class="text-sm">Keterangan</label><input type="text" name="description" required class="w-full border rounded px-3 py-2"></div>
            <div><label class="text-sm">Nominal (Rp)</label><input type="number" name="amount" required class="w-full border rounded px-3 py-2"></div>
            <div><label class="text-sm">Unggah Bukti / Nota</label><input type="file" name="receipt" required class="w-full border rounded px-3 py-2 text-sm"></div>
            <button type="submit" class="w-full bg-teal-700 text-white font-semibold py-2 rounded">Simpan Pengeluaran</button>
        </form>
    </div>
    <div class="lg:col-span-2 bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-slate-100 text-left"><tr><th class="p-2">Tanggal</th><th class="p-2">Kategori</th><th class="p-2">Keterangan</th><th class="p-2">Nominal</th><th class="p-2">Nota</th></tr></thead>
            <tbody>
                @foreach($expenses as $exp)
                    <tr class="border-t">
                        <td class="p-2">{{ $exp->expense_date->format('d/m/Y') }}</td>
                        <td class="p-2">{{ $exp->category->name }}</td>
                        <td class="p-2">{{ $exp->description }}</td>
                        <td class="p-2">Rp {{ number_format($exp->amount, 0, ',', '.') }}</td>
                        <td class="p-2"><a href="{{ asset('storage/' . $exp->receipt_path) }}" target="_blank" class="text-teal-700 underline">Nota</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
