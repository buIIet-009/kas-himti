<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KasHIMTI - Manajemen Kas Organisasi')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">
    <nav class="bg-teal-800 text-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <a href="{{ route('dashboard') }}" class="font-bold text-lg tracking-tight">KasHIMTI</a>
                @auth
                    <div class="hidden md:flex items-center gap-4 text-sm text-teal-100">
                        <a href="{{ route('dashboard') }}" class="hover:text-white">Dashboard</a>
                        <a href="{{ route('bills.index') }}" class="hover:text-white">Tagihan Kas</a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('settings.index') }}" class="hover:text-white">Atur Kas</a>
                            <a href="{{ route('payments.verify.index') }}" class="hover:text-white">Verifikasi</a>
                            <a href="{{ route('other-incomes.index') }}" class="hover:text-white">Pemasukan Lain</a>
                            <a href="{{ route('expenses.index') }}" class="hover:text-white">Pengeluaran</a>
                            <a href="{{ route('reports.monthly') }}" class="hover:text-white">Laporan Bulanan</a>
                            <a href="{{ route('members.index') }}" class="hover:text-white">Anggota</a>
                        @endif
                    </div>
                @endauth
            </div>
            @auth
                <div class="flex items-center gap-3 text-sm">
                    <span class="bg-teal-700 px-2.5 py-1 rounded text-xs">
                        {{ auth()->user()->name }} ({{ auth()->user()->isAdmin() ? 'Bendahara' : 'Anggota' }})
                    </span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-rose-600 hover:bg-rose-700 px-3 py-1 rounded text-xs font-medium">Keluar</button>
                    </form>
                </div>
            @endauth
        </div>
    </nav>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 py-6">
        @if(session('success'))
            <div class="mb-4 bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 bg-rose-50 border border-rose-300 text-rose-800 px-4 py-3 rounded">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-4 bg-rose-50 border border-rose-300 text-rose-800 px-4 py-3 rounded">
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 py-3 text-center text-xs text-slate-500">
        KasHIMTI &copy; {{ date('Y') }} Himpunan Mahasiswa Teknik Informatika — Universitas Pamulang
    </footer>
</body>
</html>
