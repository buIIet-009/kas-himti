@extends('layouts.app')
@section('title', 'Masuk - KasHIMTI')
@section('content')
<div class="max-w-md mx-auto mt-10 bg-white p-8 rounded-xl shadow border border-slate-200">
    <h1 class="text-2xl font-bold text-teal-800 mb-1">Masuk ke KasHIMTI</h1>
    <p class="text-sm text-slate-500 mb-6">Sistem Informasi Manajemen Keuangan Kas HIMTI UNPAM</p>
    <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="w-full border rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Password</label>
            <input type="password" name="password" required class="w-full border rounded-lg px-3 py-2">
        </div>
        <button type="submit" class="w-full bg-teal-700 hover:bg-teal-800 text-white font-semibold py-2.5 rounded-lg">Masuk</button>
    </form>
    <p class="text-xs text-slate-500 mt-4 text-center">Belum terdaftar? <a href="{{ route('register') }}" class="text-teal-700 font-semibold">Daftar Anggota</a></p>
</div>
@endsection
