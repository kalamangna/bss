# Catatan Perubahan

Seluruh perubahan penting pada proyek ini dicatat dalam berkas ini mengikuti format [Keep a Changelog](https://keepachangelog.com/id-ID/1.0.0/).

## [1.0.2] - 2026-12-08

### Diperbaiki
- Perbaikan: Menyesuaikan `fitBounds` dan `invalidateSize` pada peta publik `resident-map.blade.php` agar seluruh poligon batas wilayah tampil utuh saat loading awal.

## [1.0.1] - 2026-12-08

### Diperbaiki
- Perbaikan: Mengubah jalur gambar `/storage/...` menjadi `asset('storage/...')` pada 20 berkas tampilan Blade agar foto aparatur, berita, galeri, dan pengumuman termuat benar saat aplikasi di-host pada subfolder `/bss`.

## [1.0.0] - 2026-12-08

### Ditambahkan
- Fitur: Inisialisasi proyek aplikasi BSS Kelurahan Bongki untuk deployment di `server1`.
