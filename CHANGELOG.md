# Catatan Perubahan

Seluruh perubahan penting pada proyek ini dicatat dalam berkas ini mengikuti format [Keep a Changelog](https://keepachangelog.com/id-ID/1.0.0/).

## [1.0.6] - 2026-12-11

### Diperbaiki
- Perbaikan: Cek NIK pada pengajuan Keterangan Usaha kini mewajibkan tanggal lahir yang cocok, sehingga data warga tidak bisa dibaca hanya dengan menebak NIK.
- Perbaikan: Impor ulang data keluarga dan penduduk tidak lagi menimpa `status_verifikasi` dan `status_aktif` pada data yang sudah ada.
- Perbaikan: Pesan galat internal saat impor baris gagal tidak lagi disimpan apa adanya; detailnya dicatat ke log aplikasi.
- Perbaikan: Tombol submit pada form non-GET dinonaktifkan saat diproses agar data tidak tersimpan ganda.
- Perbaikan: Konfirmasi hapus, nonaktifkan, dan impor pada 16 form admin memakai dialog aplikasi menggantikan `confirm()` bawaan browser, dengan penjelasan dampak pada pesan.
- Perbaikan: Tombol keluar di sidebar bertuliskan `Logout`; label bergaris miring seperti `Bayi/Balita` dan `BPJS/JKN` diganti kata hubung.

### Diubah
- Pengujian: Penyesuaian asersi teks pada pengujian pengajuan layanan, kesehatan, dan otorisasi mengikuti label baru.

## [1.0.5] - 2026-12-08

### Diperbaiki
- Perbaikan: Menghapus penimpaan `sidebarLogo.src` ke jalur root `/images/...` pada `resources/js/app.js` dan mengompilasi ulang aset `public/build/` agar logo sidebar tetap tampil di subfolder `/bss`.

## [1.0.4] - 2026-12-08

### Diperbaiki
- Perbaikan: Menambahkan `view-transition-name: sidebar` tanpa animasi transisi dan decoding sinkron pada logo sidebar di `admin.blade.php` agar logo tidak berkedip saat navigasi halaman admin.

## [1.0.3] - 2026-12-08

### Diperbaiki
- Perbaikan: Mengubah `url('/images/kantor-kelurahan-bongki.png')` menjadi `url('{{ asset('images/kantor-kelurahan-bongki.png') }}')` pada 7 berkas Blade admin agar gambar latar termuat benar pada subfolder `/bss`.

## [1.0.2] - 2026-12-08

### Diperbaiki
- Perbaikan: Menyesuaikan `fitBounds` dan `invalidateSize` pada peta publik `resident-map.blade.php` agar seluruh poligon batas wilayah tampil utuh saat loading awal.

## [1.0.1] - 2026-12-08

### Diperbaiki
- Perbaikan: Mengubah jalur gambar `/storage/...` menjadi `asset('storage/...')` pada 20 berkas tampilan Blade agar foto aparatur, berita, galeri, dan pengumuman termuat benar saat aplikasi di-host pada subfolder `/bss`.

## [1.0.0] - 2026-12-08

### Ditambahkan
- Fitur: Inisialisasi proyek aplikasi BSS Kelurahan Bongki untuk deployment di `server1`.
