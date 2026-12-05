# Catatan penggabungan Reportly

Basis: `reportly_web-main (1).zip` (migration 7 tabel, fitur Warga, Admin [dummy]).
Ditambahkan dari `reportly_web-main.zip`: modul Petugas Dinas (PenangananController, 3 view, dashboard petugas).

Perubahan agar sesuai Rancangan_Modul_Fitur_Database_Reportly.docx:
- users.name -> users.nama (sesuai skema), semua kode/view/seeder disesuaikan.
- Petugas: `form_progres.blade.php` (nama file sebelumnya `form_progress`), `daftar_tugas.blade.php` (sebelumnya typo `.balde.php`).
- Notifikasi memakai `app/Notifications/StatusLaporanUpdated.php` (bukan `app/Http/Notification`).
- Urutan prioritas memakai CASE (portabel), bukan FIELD() yang hanya jalan di MySQL.
- .env.example: MySQL `db_reportly`.

Dibuang dari zip 1 (duplikat/tidak sesuai): model Kategori.php, auth/welcome, welcome 72 KB bawaan Laravel,
public/css/reportly.css, routes /login & /petugas/dashboard, AGENTS.md instruksi install Boost tidak dijalankan.

Belum ada di kedua zip: Admin masih DUMMY (verifikasi/disposisi, CRUD master, ekspor PDF/Excel, notifikasi saat verifikasi).
