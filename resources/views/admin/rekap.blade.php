@extends('layouts.admin')
@section('title', 'Rekap Harian')
@section('content')
<h2 class="font-bold text-2xl mb-4">Rekap Harian — {{ \Carbon\Carbon::parse($tanggal)->format('d M Y') }}</h2>
<div class="bg-white rounded-xl shadow-sm px-4 py-3 mb-5 flex flex-wrap gap-x-8 gap-y-2">
    <p class="text-sm"><span class="text-xl font-extrabold">{{ $stats['total'] }}</span> <span class="text-slate-600">Total Izin</span></p>
    <p class="text-sm"><span class="text-xl font-extrabold text-green-700">{{ $stats['diizinkan'] }}</span> <span class="text-slate-600">Diizinkan</span></p>
    <p class="text-sm"><span class="text-xl font-extrabold text-amber-700">{{ $stats['menunggu'] }}</span> <span class="text-slate-600">Menunggu Scan</span></p>
</div>
@php $menungguItems = $list->getCollection()->filter(fn ($r) => !$r->isDiizinkan()); @endphp
@if ($status !== 'diizinkan' && $menungguItems->isNotEmpty())
<section class="bg-amber-50 border border-amber-200 rounded-xl shadow-sm p-4 mb-5">
    <h3 class="font-bold mb-1">Menunggu Scan ({{ $stats['menunggu'] }})</h3>
    <p class="text-sm text-slate-600 mb-3">Siswa berikut sudah mengisi form tetapi belum scan QR lobi.</p>
    <ul class="divide-y">
        @foreach ($menungguItems as $r)
        <li class="py-2 flex flex-wrap items-center gap-x-3 gap-y-1">
            <span class="font-medium">{{ $r->nama_siswa }}</span>
            <span class="text-sm text-slate-600">{{ $r->kelas?->nama }} &middot; <span class="font-mono">{{ $r->kode }}</span></span>
            <span class="text-sm text-slate-600 flex-1">{{ $r->keterangan }}</span>
            <form method="POST" action="{{ route('admin.izin.diizinkan', $r) }}">@csrf<button class="text-blue-700 underline text-sm">Tandai Diizinkan</button></form>
        </li>
        @endforeach
    </ul>
    @if ($stats['menunggu'] > $menungguItems->count())
    <p class="text-sm mt-3"><a class="text-blue-700 underline" href="{{ route('admin.rekap', ['tanggal' => $tanggal, 'status' => 'menunggu']) }}">Lihat semua yang menunggu scan</a></p>
    @endif
</section>
@endif
<form method="GET" action="{{ route('admin.rekap') }}" class="bg-white rounded-xl shadow-sm p-4 mb-5 flex flex-wrap gap-3 items-end">
    <div><label class="block text-sm font-medium mb-1">Tanggal</label><input type="date" name="tanggal" value="{{ $tanggal }}" class="border rounded-lg px-3 py-2"></div>
    <div class="flex-1 min-w-[180px]"><label class="block text-sm font-medium mb-1">Cari nama / kode / no. absen</label><input type="text" name="q" value="{{ $q }}" class="w-full border rounded-lg px-3 py-2" placeholder="Cari..."></div>
    <div><label class="block text-sm font-medium mb-1">Status</label><select name="status" class="border rounded-lg px-3 py-2"><option value="">Semua</option><option value="menunggu" @selected($status==='menunggu')>Menunggu Scan</option><option value="diizinkan" @selected($status==='diizinkan')>Diizinkan</option></select></div>
    <div><label class="block text-sm font-medium mb-1">Kelas</label><select name="kelas_id" class="border rounded-lg px-3 py-2"><option value="">Semua kelas</option>@foreach($kelas as $k)<option value="{{ $k->id }}" @selected((string)$kelasId===(string)$k->id)>{{ $k->nama }}</option>@endforeach</select></div>
    <button class="bg-blue-700 text-white px-4 py-2 rounded-lg">Filter</button>
    <a href="{{ route('admin.rekap.export', ['tanggal'=>$tanggal]) }}" class="bg-green-700 text-white px-4 py-2 rounded-lg">Export CSV</a>
</form>
<div class="bg-white rounded-xl shadow-sm overflow-x-auto">
    <table class="w-full text-sm min-w-[820px]">
        <thead class="bg-slate-50 text-left"><tr>
            <th class="px-4 py-3">Kode</th><th class="px-4 py-3">Nama</th><th class="px-4 py-3">No. Absen</th><th class="px-4 py-3">Kelas</th><th class="px-4 py-3">Jurusan</th><th class="px-4 py-3">Keterangan</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Diizinkan Pada</th><th class="px-4 py-3">Aksi</th>
        </tr></thead>
        <tbody class="divide-y">
        @forelse ($list as $r)
            <tr>
                <td class="px-4 py-3 font-mono">{{ $r->kode }}</td>
                <td class="px-4 py-3 font-medium">{{ $r->nama_siswa }}</td>
                <td class="px-4 py-3">{{ $r->no_absen }}</td>
                <td class="px-4 py-3">{{ $r->kelas?->nama }}</td>
                <td class="px-4 py-3">{{ $r->jurusan?->kode }}</td>
                <td class="px-4 py-3">{{ $r->keterangan }}</td>
                <td class="px-4 py-3"><span class="px-2 py-1 rounded-full text-xs font-semibold {{ $r->isDiizinkan() ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">{{ $r->statusLabel() }}</span></td>
                <td class="px-4 py-3">{{ $r->diizinkan_pada?->format('H:i') ?? '—' }}@if($r->qrMasuk)<span class="text-slate-500"> ({{ $r->qrMasuk->nama }})</span>@endif</td>
                <td class="px-4 py-3">@unless($r->isDiizinkan())<form method="POST" action="{{ route('admin.izin.diizinkan', $r) }}">@csrf<button class="text-blue-700 underline">Tandai Diizinkan</button></form>@else<span class="text-slate-500">—</span>@endunless</td>
            </tr>
        @empty
            <tr><td colspan="9" class="px-4 py-8 text-center text-slate-500">Tidak ada data izin untuk filter ini. Coba ubah tanggal atau longgarkan filter di atas.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $list->links() }}</div>
@endsection
