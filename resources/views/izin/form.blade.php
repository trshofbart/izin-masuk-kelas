@extends('layouts.app')
@section('title', 'Form Izin Masuk Kelas')
@section('content')
<div class="bg-white rounded-2xl shadow p-5">
    <h2 class="font-bold text-xl mb-1">Form Izin Masuk Kelas</h2>
    <p class="text-sm text-slate-600 mb-5">Isi form ini, lalu scan QR Izin Masuk Kelas di lobi. Setelah scan berhasil, status di halaman Anda otomatis menjadi <strong>Diizinkan</strong>.</p>
    <form method="POST" action="{{ route('izin.store') }}" class="space-y-4">
        @csrf
        <div>
            <label for="tanggal" class="block text-sm font-medium mb-1">Tanggal</label>
            <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" class="w-full border rounded-lg px-3 py-2 bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600" readonly>
            <p class="text-xs text-slate-600 mt-1">Otomatis terisi tanggal hari ini.</p>
        </div>
        <div>
            <label for="nama_siswa" class="block text-sm font-medium mb-1">Nama Siswa <span class="text-red-600">*</span></label>
            <input type="text" id="nama_siswa" name="nama_siswa" value="{{ old('nama_siswa') }}" required class="w-full border rounded-lg px-3 py-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600" placeholder="Nama lengkap">
        </div>
        <div>
            <label for="no_absen" class="block text-sm font-medium mb-1">No. Absen <span class="text-red-600">*</span></label>
            <input type="text" id="no_absen" name="no_absen" value="{{ old('no_absen') }}" required class="w-full border rounded-lg px-3 py-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600" placeholder="Contoh: 12">
        </div>
        <div>
            <label for="kelas_id" class="block text-sm font-medium mb-1">Kelas <span class="text-red-600">*</span></label>
            <select name="kelas_id" id="kelas_id" required class="w-full border rounded-lg px-3 py-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600">
                <option value="">— Pilih kelas —</option>
                @foreach ($kelas as $k)
                    <option value="{{ $k->id }}" data-jurusan="{{ $k->jurusan->kode }} — {{ $k->jurusan->nama }}" @selected(old('kelas_id') == $k->id)>{{ $k->nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="jurusan_label" class="block text-sm font-medium mb-1">Jurusan</label>
            <input type="text" id="jurusan_label" readonly class="w-full border rounded-lg px-3 py-2 bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600" placeholder="Otomatis mengikuti kelas">
        </div>
        <div>
            <label for="keterangan" class="block text-sm font-medium mb-1">Keterangan <span class="text-red-600">*</span></label>
            <textarea id="keterangan" name="keterangan" required rows="3" class="w-full border rounded-lg px-3 py-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600" placeholder="Contoh: Terlambat karena ban motor bocor">{{ old('keterangan') }}</textarea>
        </div>
        <button class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-3 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-600">Kirim &amp; Lanjut Scan QR</button>
    </form>
</div>
<script>
    const sel = document.getElementById('kelas_id');
    const jur = document.getElementById('jurusan_label');
    function syncJur(){ const o = sel.options[sel.selectedIndex]; jur.value = o ? (o.dataset.jurusan || '') : ''; }
    sel.addEventListener('change', syncJur); syncJur();
</script>
@endsection
