@extends('layouts.app')
@section('title', 'Pembayaran Kas - KasHIMTI')
@section('content')
<div class="max-w-lg mx-auto bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
    <h1 class="text-xl font-bold mb-2">Bayar Tagihan Kas {{ $bill->month }}/{{ $bill->year }}</h1>
    <p class="text-sm text-slate-600 mb-4">Nominal Tagihan: <strong class="text-teal-700">Rp {{ number_format($bill->amount, 0, ',', '.') }}</strong></p>
    <form action="{{ route('payments.store', $bill) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Pilih Metode Pembayaran</label>
            <select name="payment_method" required class="w-full border rounded-lg px-3 py-2">
                <option value="Transfer Bank">Transfer Bank (BCA 1234567890 a.n. Bendahara HIMTI)</option>
                <option value="QRIS">QRIS HIMTI Universitas Pamulang</option>
                <option value="Virtual Account">Virtual Account (VA 880123456789)</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Unggah Bukti Pembayaran (JPG/PNG/PDF, maks 2MB)</label>
            <input type="file" name="proof" required class="w-full border rounded-lg px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Catatan (Opsional)</label>
            <input type="text" name="notes" class="w-full border rounded-lg px-3 py-2" placeholder="Misal: Transfer dari rekening BCA">
        </div>
        <button type="submit" class="w-full bg-teal-700 hover:bg-teal-800 text-white font-semibold py-2.5 rounded-lg">Kirim Bukti Pembayaran</button>
    </form>
</div>
@endsection
