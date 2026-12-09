# UrbanCare — Platform Pelaporan dan Monitoring Fasilitas Kota

**Kelompok B-C — SI-48-05**

UrbanCare adalah aplikasi web berbasis **Laravel 12** untuk melaporkan dan memantau kerusakan fasilitas kota, seperti jalan rusak, lampu penerangan mati, trotoar, drainase, dan taman. Platform ini menyatukan pelaporan, verifikasi, penugasan petugas, dan pemantauan progres penanganan dalam satu sistem. Dengan begitu, warga bisa mengikuti perkembangan laporannya dan proyek ini ikut mendukung **SDG 11 (Sustainable Cities and Communities)**.

UrbanCare memiliki tiga role pengguna:

| Role | Peran Utama |
| :--- | :--- |
| **Warga** | Membuat dan mengelola laporan kerusakan, memantau status, menerima notifikasi, memberi ulasan, mengirim aspirasi, dan menggunakan chat bantuan. |
| **Admin** | Mengelola data master, memverifikasi laporan, menugaskan petugas, memantau dashboard, serta mengelola program pemeliharaan dan konten edukasi. |
| **Petugas** | Melihat tugas, mencatat inspeksi fasilitas, mengatur jadwal penanganan, dan memperbarui progres disertai foto bukti. |

---

## 👥 Tim Pengembang (Kelompok B-C)

| NIM | Nama Lengkap | Pembagian PBI |
| :--- | :--- | :--- |
| 102022400006 | Fie Amrina Salsabila | PBI-04, PBI-06 |
| 102022400025 | Muhammad Rafli Al Faruqi | PBI-02, PBI-07, PBI-12 |
| 102022400069 | Siti Fadhilah Nur Nisrina | PBI-01, PBI-10 |
| 102022400272 | Lutfi Ardhya Tri Kusumawardhani | PBI-03, PBI-09 |
| 102022430002 | Farhan Zulfadhli | PBI-05, PBI-08, PBI-13 |

> PBI-11, PBI-14, dan PBI-15 belum dicantumkan karena penanggung jawabnya belum ditetapkan di dokumen proyek.

### Daftar PBI

| PBI | Jira | Fitur |
| :--- | :--- | :--- |
| PBI-01 | SCRUM-5 | Autentikasi (registrasi, login/logout), middleware role, beranda Warga |
| PBI-02 | SCRUM-6 | Master wilayah (kecamatan & kelurahan) dan kategori masalah |
| PBI-03 | SCRUM-7 | Master prioritas dan fasilitas kota |
| PBI-04 | SCRUM-10 | Buat & kelola laporan Warga |
| PBI-05 | SCRUM-16 | Unit penanganan dan inventaris material |
| PBI-06 | SCRUM-9 | Verifikasi laporan oleh Admin (terima/tolak) |
| PBI-07 | SCRUM-11 | Penugasan petugas dan dashboard Petugas |
| PBI-08 | SCRUM-12 | Inspeksi fasilitas kota dan jadwal penanganan |
| PBI-09 | SCRUM-13 | Progres penanganan dan unggah foto bukti |
| PBI-10 | SCRUM-14 | Program pemeliharaan dan dashboard Admin |
| PBI-11 | — | Ulasan dan aspirasi Warga |
| PBI-12 | SCRUM-17 | Pelacakan status laporan |
| PBI-13 | SCRUM-18 | Notifikasi otomatis perubahan status & penugasan |
| PBI-14 | — | Riwayat aktivitas laporan |
| PBI-15 | — | Chat bantuan dan konten edukasi |

---

## ✨ Fitur Utama

- **Autentikasi & hak akses**: registrasi, login/logout, dan middleware untuk role Warga, Admin, dan Petugas.
- **Manajemen data master**: kecamatan, kelurahan, kategori masalah, prioritas, fasilitas kota, unit penanganan, dan inventaris material (dengan pencarian dan filter stok).
- **Pelaporan kerusakan**: Warga membuat laporan berisi judul, kategori, deskripsi, lokasi, dan foto.
- **Verifikasi laporan**: Admin menerima laporan dengan memilih kategori dan prioritas, atau menolaknya dengan alasan.
- **Penugasan & dashboard Petugas**: Admin menunjuk petugas, lalu Petugas melihat daftar tugas aktif.
- **Inspeksi & jadwal penanganan**: Petugas mencatat hasil inspeksi fasilitas dan mengatur jadwal perbaikan.
- **Progres & bukti penanganan**: status diperbarui ke *Diproses*, lalu ke *Selesai* dengan foto bukti wajib.
- **Dashboard Admin & program pemeliharaan**: rekap laporan per status, kategori, dan prioritas.
- **Ulasan & aspirasi**: Warga mengulas laporan yang sudah selesai dan mengirim saran.
- **Pelacakan status**: detail progres, foto hasil penanganan, dan alasan penolakan.
- **Notifikasi otomatis**: badge belum dibaca serta tombol tandai dibaca (satu per satu atau semua).
- **Riwayat aktivitas**: log perubahan status laporan secara kronologis.
- **Chat bantuan & konten edukasi**: komunikasi Warga–Admin dan artikel edukasi kota.

### Alur Status Laporan

```text
Menunggu Verifikasi ──(ditolak + alasan)──► Ditolak
        │ (diterima + kategori & prioritas)
        ▼
  Diverifikasi ──► Ditugaskan ──► Diproses ──► Selesai (wajib foto bukti)
```

---

## 🛠️ Teknologi

| Kategori | Teknologi |
| :--- | :--- |
| Backend | Laravel 12, PHP 8.2+ (MVC, Eloquent ORM) |
| Frontend | Blade, Tailwind CSS |
| Asset Bundler | Vite |
| Database | MySQL (XAMPP) |
| Testing | PHPUnit, Laravel Dusk |
| Version Control | Git & GitHub ([URBANCARE-SI4805/Urbancare](https://github.com/URBANCARE-SI4805/Urbancare)) |
| Manajemen Proyek | Jira Software (board `SCRUM`) |

---

## 🚀 Instalasi & Menjalankan Lokal

### Prasyarat
- PHP 8.2+ dan Composer
- Node.js dan npm
- MySQL (misalnya melalui XAMPP)

### Langkah Instalasi

```bash
# 1. Clone repository
git clone https://github.com/URBANCARE-SI4805/Urbancare.git
cd Urbancare

# 2. Install dependency
composer install
npm install

# 3. Siapkan environment
cp .env.example .env
php artisan key:generate
```

Atur koneksi database di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=urbancare
DB_USERNAME=root
DB_PASSWORD=
```

```bash
# 4. Migrasi dan isi data awal
php artisan migrate --seed

# 5. Hubungkan folder storage untuk foto laporan
php artisan storage:link

# 6. Jalankan aplikasi (di dua terminal terpisah)
php artisan serve
npm run dev
```

Aplikasi bisa dibuka di **http://127.0.0.1:8000**. Untuk build aset produksi, jalankan `npm run build`.

---

## 🧪 Menjalankan Test

```bash
# Jalankan semua test PHPUnit
php artisan test

# Jalankan satu class test tertentu
php artisan test --filter=InspeksiFasilitasTest

# Bersihkan cache bila diperlukan
php artisan optimize:clear
```

---

## 🤝 Alur Kontribusi

1. Kerjakan di branch pribadi, jangan commit langsung ke `main`.
2. Setiap commit dan Pull Request wajib menyertakan Jira Issue Key, misalnya `SCRUM-12 Menambahkan ...`.
3. Pull Request harus di-review oleh 1–2 anggota tim sebelum di-merge.
4. Jangan pernah meng-commit file `.env`.
5. **Git Freeze: 20 Desember 2026.**
