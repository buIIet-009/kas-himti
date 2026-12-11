<?php

namespace Database\Seeders;

use App\Models\Bill;
use App\Models\Expense;
use App\Models\MonthlySetting;
use App\Models\OtherIncome;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;

class MonthlyDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $members = User::where('role', 'member')->get();

        // Periode Oktober, November, Desember 2026
        $periods = [
            ['month' => 10, 'year' => 2026, 'amount' => 25000, 'due_date' => '2026-10-15'],
            ['month' => 11, 'year' => 2026, 'amount' => 25000, 'due_date' => '2026-11-15'],
            ['month' => 12, 'year' => 2026, 'amount' => 25000, 'due_date' => '2026-12-15'],
        ];

        foreach ($periods as $p) {
            $setting = MonthlySetting::create([
                ...$p,
                'created_by' => $admin->id,
            ]);

            foreach ($members as $idx => $member) {
                $status = Bill::STATUS_PAID;
                if ($p['month'] === 11 && $idx >= 4) {
                    $status = Bill::STATUS_UNPAID; // Rizky menunggak Nov
                } elseif ($p['month'] === 12) {
                    if ($idx <= 1) $status = Bill::STATUS_PAID;
                    elseif ($idx === 2) $status = Bill::STATUS_PENDING; // Dimas menunggu verifikasi
                    else $status = Bill::STATUS_UNPAID;
                }

                $bill = Bill::create([
                    'user_id' => $member->id,
                    'monthly_setting_id' => $setting->id,
                    'month' => $p['month'],
                    'year' => $p['year'],
                    'amount' => $p['amount'],
                    'status' => $status,
                ]);

                if ($status !== Bill::STATUS_UNPAID) {
                    $methods = ['Transfer Bank', 'QRIS', 'Virtual Account'];
                    Payment::create([
                        'bill_id' => $bill->id,
                        'payment_method' => $methods[$idx % 3],
                        'proof_path' => 'bukti_bayar/sample_bukti.jpg',
                        'paid_at' => "{$p['year']}-{$p['month']}-10 10:00:00",
                        'verification_status' => $status === Bill::STATUS_PAID ? 'Disetujui' : 'Menunggu verifikasi',
                        'verified_by' => $status === Bill::STATUS_PAID ? $admin->id : null,
                        'verified_at' => $status === Bill::STATUS_PAID ? "{$p['year']}-{$p['month']}-11 09:00:00" : null,
                    ]);
                }
            }
        }

        OtherIncome::create([
            'income_date' => '2026-10-20',
            'source_name' => 'Sponsor Workshop Web',
            'description' => 'Dana sponsor kegiatan workshop Laravel HIMTI',
            'amount' => 300000,
            'recorded_by' => $admin->id,
        ]);

        OtherIncome::create([
            'income_date' => '2026-12-03',
            'source_name' => 'Donasi Alumni',
            'description' => 'Sumbangan kas organisasi dari alumni angkatan 2021',
            'amount' => 200000,
            'recorded_by' => $admin->id,
        ]);

        Expense::create([
            'expense_date' => '2026-10-18',
            'expense_category_id' => 1,
            'description' => 'Snack & air mineral rapat perdana pengurus',
            'amount' => 75000,
            'receipt_path' => 'nota_pengeluaran/nota_okt_1.jpg',
            'recorded_by' => $admin->id,
        ]);

        Expense::create([
            'expense_date' => '2026-11-12',
            'expense_category_id' => 2,
            'description' => 'Cetak banner & ATK rapat kerja HIMTI',
            'amount' => 120000,
            'receipt_path' => 'nota_pengeluaran/nota_nov_1.jpg',
            'recorded_by' => $admin->id,
        ]);

        Expense::create([
            'expense_date' => '2026-12-05',
            'expense_category_id' => 3,
            'description' => 'Sewa proyektor & kabel HDMI seminar kampus',
            'amount' => 85000,
            'receipt_path' => 'nota_pengeluaran/nota_des_1.jpg',
            'recorded_by' => $admin->id,
        ]);

        Expense::create([
            'expense_date' => '2026-12-08',
            'expense_category_id' => 1,
            'description' => 'Konsumsi rapat evaluasi akhir semester',
            'amount' => 65000,
            'receipt_path' => 'nota_pengeluaran/nota_des_2.jpg',
            'recorded_by' => $admin->id,
        ]);
    }
}
