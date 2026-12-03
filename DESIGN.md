# Identitas Visual — Izin Masuk Kelas SMKN 5 Surakarta

Catatan singkat supaya pilihan warna dan bentuk di aplikasi ini punya alasan
tertulis, bukan sekadar bawaan framework. Ditulis 3 Des 2026 menyusul audit
antislop-001 (temuan 4 dan 11).

## Warna

- **Biru-700 (`#1d4ed8`, theme-color)** adalah warna utama aplikasi: header,
  tombol utama, dan penanda aplikasi di layar HP siswa. Biru dipilih karena
  terbaca tenang dan resmi untuk alur perizinan sekolah — siswa yang terlambat
  tidak perlu disambut warna yang menegangkan — dan konsisten dengan nuansa
  biru yang sudah dipakai identitas visual SMKN 5 Surakarta pada logo di
  header.
- **Slate** dipakai untuk teks dan permukaan netral (latar admin slate-100,
  header admin slate-800, teks slate-800). Teks kecil memakai slate-600
  (#475569) dan teks pendukung slate-500 (#64748b) supaya kontrasnya lolos
  WCAG AA di atas putih maupun latar blue-50; slate-400 tidak dipakai untuk
  teks karena gagal kontras (2,56:1).
- **Warna status hanya untuk keadaan nyata**, bukan hiasan: amber = menunggu
  scan, hijau = diizinkan, merah = galat/hapus. Panel DIIZINKAN memakai
  green-700 dengan teks putih (5,02:1) karena halaman itu ditunjukkan siswa
  ke guru/petugas di lobi.
- Latar publik blue-50 dengan kartu putih: permukaan baca utama tetap putih
  supaya teks panjang (keterangan izin) nyaman dibaca di HP di luar ruangan.

## Bentuk

- Kartu utama (form siswa, halaman status, panel lobi) memakai
  `rounded-2xl shadow` — satu-satunya permukaan yang menjadi fokus tugas.
- Kartu pendukung (statistik, filter, tabel, kartu QR, daftar di lobi)
  memakai `rounded-xl shadow-sm` supaya hierarkinya lebih rendah dari kartu
  utama.
- Tombol utama tinggi sentuh minimal py-3; fokus keyboard ditandai
  `focus-visible:ring-2` biru pada input dan tombol publik.
