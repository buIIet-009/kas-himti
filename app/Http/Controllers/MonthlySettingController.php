<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\MonthlySetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MonthlySettingController extends Controller
{
    public function index()
    {
        $settings = MonthlySetting::withCount('bills')
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->get();

        return view('settings.index', compact('settings'));
    }

    public function storeAndGenerate(Request $request)
    {
        $data = $request->validate([
            'month' => ['required', 'integer', 'between:1,12'],
            'year' => ['required', 'integer', 'min:2024', 'max:2035'],
            'amount' => ['required', 'integer', 'min:1000'],
            'due_date' => ['required', 'date'],
        ]);

        DB::transaction(function () use ($data) {
            $setting = MonthlySetting::updateOrCreate(
                ['month' => $data['month'], 'year' => $data['year']],
                [
                    'amount' => $data['amount'],
                    'due_date' => $data['due_date'],
                    'created_by' => Auth::id(),
                ]
            );

            $activeMembers = User::where('role', 'member')->where('is_active', true)->get();

            foreach ($activeMembers as $member) {
                Bill::firstOrCreate(
                    [
                        'user_id' => $member->id,
                        'month' => $data['month'],
                        'year' => $data['year'],
                    ],
                    [
                        'monthly_setting_id' => $setting->id,
                        'amount' => $data['amount'],
                        'status' => Bill::STATUS_UNPAID,
                    ]
                );
            }
        });

        return back()->with('success', 'Nominal kas bulanan disimpan dan tagihan anggota aktif berhasil dibuat.');
    }
}
