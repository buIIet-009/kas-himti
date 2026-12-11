@extends('layouts.app')
@section('title', 'Kelola Anggota - KasHIMTI')
@section('content')
<h1 class="text-2xl font-bold mb-4">Data Anggota Aktif HIMTI</h1>
<div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm">
    <table class="w-full text-sm">
        <thead class="bg-slate-100 text-left"><tr><th class="p-2">NIM</th><th class="p-2">Nama</th><th class="p-2">Email</th><th class="p-2">Status</th><th class="p-2">Aksi</th></tr></thead>
        <tbody>
            @foreach($members as $m)
                <tr class="border-t">
                    <td class="p-2">{{ $m->nim }}</td>
                    <td class="p-2">{{ $m->name }}</td>
                    <td class="p-2">{{ $m->email }}</td>
                    <td class="p-2">{{ $m->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                    <td class="p-2">
                        <form action="{{ route('members.toggle', $m) }}" method="POST">@csrf @method('PATCH')<button class="text-teal-700 font-semibold text-xs">Ubah Status</button></form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
