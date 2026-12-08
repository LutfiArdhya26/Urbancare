# RAFLI_BPI12 — Panduan Implementasi SCRUM-17 (BPI-12)

**Tiket Jira:** SCRUM-17 (BPI-12: Pelacakan Status dan Perkembangan Laporan oleh Warga)  
**Penanggung Jawab:** Muhammad Rafli Al Faruqi (Rafli)  
**Role Utama:** Warga

## Aturan Umum
- **DILARANG menjalankan perintah git apa pun** (`git status`, `git add`, `git commit`, `git push`, `git checkout`, `git branch`, `git merge`, dll.). Semua commit dilakukan manual oleh user per tahap.
- **DILARANG menjalankan `php artisan migrate:fresh`** atau mengubah migrasi database yang sudah ada.
- Jangan menyentuh modul/file milik PBI anggota lain (seperti file controller/view Admin, Petugas, maupun test anggota lain).
- Gunakan model, relasi, dan service yang sudah ada (`Laporan`, `StatusLaporan`, `ProgresPenanganan`, `Lampiran`, `Wilayah`, `KategoriMasalah`, `Prioritas`, `StatusLaporanService`).

---

## Tahap 1 — Route, Relasi Model, & Controller Pelacakan Warga
**Target:**
- Memastikan route pelacakan laporan warga (`routes/web.php`) terpasang rapi di bawah middleware role warga (`warga.laporan.index` dan `warga.laporan.show` sesuai konvensi proyek).
- Memastikan relasi pada model (`Laporan`, `ProgresPenanganan`, `Lampiran`, `StatusLaporan`) siap memuat data status, lampiran awal, dan riwayat progres penanganan.
- Memperbarui `app/Http/Controllers/Warga/LaporanController.php`:
  - `index`: menampilkan hanya laporan milik warga yang sedang login, menggunakan eager loading, serta mendukung filter status dan pencarian kata kunci/kode laporan.
  - `show`: memvalidasi kepemilikan laporan (tolak `403` jika bukan milik warga yang login) dan memuat detail laporan, status, lampiran awal, serta riwayat `ProgresPenanganan` beserta lampiran bukti penanganannya secara terurut.

---

## Tahap 2 — Halaman Daftar & Filter Pelacakan Laporan Warga
**Target:**
- Memperbarui `resources/views/warga/laporan/index.blade.php` (dan tautan navigasi di `resources/views/layouts/warga.blade.php` / `resources/views/warga/beranda.blade.php` bila diperlukan).
- Menampilkan daftar laporan milik warga dengan informasi kode/identitas laporan, judul, kategori/wilayah, tanggal, badge status laporan terkini, serta tombol/tautan detail pelacakan (`warga.laporan.show`).
- Menyediakan form filter status dan pencarian yang mempertahankan query parameter saat paginasi.

---

## Tahap 3 — Halaman Detail Pelacakan Status & Perkembangan Penanganan
**Target:**
- Membuat/melengkapi `resources/views/warga/laporan/show.blade.php`.
- Menampilkan ringkasan detail laporan, foto/lampiran bukti awal laporan, status laporan terkini beserta alur tahapan statusnya, dan riwayat `ProgresPenanganan` (catatan progres, hasil penanganan, waktu pembaruan, petugas/unit terkait, serta foto bukti penanganan jika ada).

---

## Tahap 4 — Feature Test Pelacakan Laporan Warga
**Target:**
- Membuat `tests/Feature/PelacakanLaporanWargaTest.php`.
- Menguji daftar laporan hanya menampilkan milik warga yang login, filter status/pencarian berfungsi, halaman detail menampilkan status dan riwayat `ProgresPenanganan`, akses laporan warga lain ditolak (`403`), dan role non-warga/guest ditolak sesuai aturan aplikasi.
- Menjalankan `php artisan test --filter=PelacakanLaporanWargaTest` dan memastikan seluruh test lulus.