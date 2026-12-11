<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #1e293b; }
        h1 { font-size: 16px; margin-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        th, td { border: 1px solid #cbd5e1; padding: 6px; text-align: left; }
        th { background: #f1f5f9; }
        .num { text-align: right; }
    </style>
</head>
<body>
    <h1>Laporan Keuangan Kas HIMTI — Periode {{ $month }}/{{ $year }}</h1>
    <table>
        <tr><th>Saldo Awal</th><td class="num">Rp {{ number_format($openingBalance, 0, ',', '.') }}</td></tr>
        <tr><th>Pemasukan Kas Anggota</th><td class="num">Rp {{ number_format($kasIncome, 0, ',', '.') }}</td></tr>
        <tr><th>Pemasukan Lain-lain</th><td class="num">Rp {{ number_format($otherIncomeTotal, 0, ',', '.') }}</td></tr>
        <tr><th>Total Pengeluaran</th><td class="num">Rp {{ number_format($totalExpense, 0, ',', '.') }}</td></tr>
        <tr><th>Saldo Akhir (Saldo Awal Bulan Berikutnya)</th><th class="num">Rp {{ number_format($closingBalance, 0, ',', '.') }}</th></tr>
    </table>

    <h3>Rincian Pengeluaran</h3>
    <table>
        <thead><tr><th>Tanggal</th><th>Kategori</th><th>Keterangan</th><th class="num">Nominal</th></tr></thead>
        <tbody>
            @foreach($expenses as $exp)
                <tr><td>{{ $exp->expense_date->format('d/m/Y') }}</td><td>{{ $exp->category->name }}</td><td>{{ $exp->description }}</td><td class="num">Rp {{ number_format($exp->amount, 0, ',', '.') }}</td></tr>
            @endforeach
        </tbody>
    </table>

    <h3>Status Iuran Anggota</h3>
    <p><strong>Lunas ({{ $paidMembers->count() }}):</strong> {{ $paidMembers->pluck('user.name')->implode(', ') ?: '-' }}</p>
    <p><strong>Menunggak / Belum Lunas ({{ $unpaidMembers->count() }}):</strong> {{ $unpaidMembers->pluck('user.name')->implode(', ') ?: '-' }}</p>
</body>
</html>
