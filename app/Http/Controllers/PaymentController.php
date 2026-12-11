<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function create(Bill $bill)
    {
        if ($bill->user_id !== Auth::id() && ! Auth::user()->isAdmin()) {
            abort(403);
        }

        return view('payments.create', compact('bill'));
    }

    public function store(Request $request, Bill $bill)
    {
        if ($bill->user_id !== Auth::id() && ! Auth::user()->isAdmin()) {
            abort(403);
        }

        if ($bill->status === Bill::STATUS_PAID) {
            return back()->with('error', 'Tagihan ini sudah berstatus Lunas.');
        }

        $data = $request->validate([
            'payment_method' => ['required', 'in:Transfer Bank,QRIS,Virtual Account'],
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $path = $request->file('proof')->store('bukti_bayar', 'public');

        DB::transaction(function () use ($bill, $data, $path) {
            Payment::create([
                'bill_id' => $bill->id,
                'payment_method' => $data['payment_method'],
                'proof_path' => $path,
                'paid_at' => now(),
                'verification_status' => 'Menunggu verifikasi',
                'notes' => $data['notes'] ?? null,
            ]);

            $bill->update(['status' => Bill::STATUS_PENDING]);
        });

        return redirect()->route('dashboard')->with('success', 'Bukti pembayaran berhasil diunggah dan menunggu verifikasi bendahara.');
    }

    public function verifyIndex()
    {
        $payments = Payment::with(['bill.user'])
            ->orderByRaw("FIELD(verification_status, 'Menunggu verifikasi', 'Disetujui', 'Ditolak')")
            ->latest()
            ->paginate(15);

        return view('payments.verify', compact('payments'));
    }

    public function approve(Payment $payment)
    {
        DB::transaction(function () use ($payment) {
            $payment->update([
                'verification_status' => 'Disetujui',
                'verified_by' => Auth::id(),
                'verified_at' => now(),
            ]);
            $payment->bill->update(['status' => Bill::STATUS_PAID]);
        });

        return back()->with('success', 'Pembayaran diverifikasi. Status tagihan berubah menjadi Lunas.');
    }

    public function reject(Request $request, Payment $payment)
    {
        $request->validate(['notes' => ['nullable', 'string', 'max:255']]);

        DB::transaction(function () use ($request, $payment) {
            $payment->update([
                'verification_status' => 'Ditolak',
                'verified_by' => Auth::id(),
                'verified_at' => now(),
                'notes' => $request->input('notes', 'Bukti pembayaran tidak valid.'),
            ]);
            $payment->bill->update(['status' => Bill::STATUS_UNPAID]);
        });

        return back()->with('success', 'Pembayaran ditolak. Anggota dapat mengunggah ulang bukti bayar.');
    }
}
