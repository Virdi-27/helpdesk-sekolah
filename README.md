# 🛠️ Helpdesk Sekolah

**Sistem Helpdesk Pengaduan & Layanan Servis Fasilitas Sekolah**

Aplikasi berbasis web untuk mengelola pengaduan kerusakan fasilitas sekolah, penugasan teknisi, dan pemantauan status perbaikan.

## ✨ Fitur Utama

- Login dan registrasi pengguna.
- Pengajuan tiket beserta upload foto.
- Pengelolaan kategori fasilitas.
- Penugasan tiket kepada teknisi.
- Pembaruan status dan riwayat pengerjaan.
- Filter tiket dan laporan pengaduan.

## 👥 Akun Pengujian

| Role | Username | Password |
|---|---|---|
| Pelapor | `pelapor1` | `pelapor123` |
| Teknisi | `teknisi1` | `teknisi123` |
| Kepala Sarpras | `sarpras1` | `sarpras123` |

## ⚙️ Instalasi

### 🪟 Windows (Laragon)

1. Install dan jalankan Laragon.
2. Clone repository ke folder `C:\laragon\www`.
3. Jalankan Apache dan MySQL.
4. Buka phpMyAdmin.
5. Buat database `helpdesk_sekolah`.
6. Import file `helpdesk_sekolah.sql`.
7. Sesuaikan konfigurasi database pada `config/koneksi.php`.
8. Buka aplikasi:

   `http://localhost/helpdesk-sekolah/`

### 🐧 Linux (CachyOS)

1. Pastikan Apache, PHP, dan MariaDB sudah terpasang.
2. Clone repository:
   ```bash
   git clone URL_REPOSITORY
   ```
3. Pindahkan proyek ke direktori web:
   ```bash
   sudo cp -r helpdesk-sekolah /srv/http/projects/
   ```
4. Jalankan Apache dan MariaDB:
   ```bash
   sudo systemctl start httpd
   sudo systemctl start mariadb
   ```
5. Buat database `helpdesk_sekolah`, lalu import `helpdesk_sekolah.sql`.
6. Sesuaikan konfigurasi database pada `config/koneksi.php`.
7. Buka aplikasi:

   `http://localhost/projects/helpdesk-sekolah/`

## 💻 Teknologi

- PHP Native (MySQLi)
- MySQL / MariaDB
- HTML & CSS
- Apache

---

**Project:** Helpdesk Sekolah  
**Mata Pelajaran:** Pemrograman Web  
**Tahun:** 2026