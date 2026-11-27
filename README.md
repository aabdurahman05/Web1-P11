# Web Programming 1 - Modul 10-11: CRUD Media (PHP Upload + JS DOM) + Bootstrap/Tailwind

## Cara menjalankan (Laragon)
1. Ekstrak folder `afteruts` ke `C:\laragon\www\afteruts`
2. Start All (Apache + MySQL) di Laragon.
3. Buka phpMyAdmin (http://localhost/phpmyadmin) -> tab **Import** -> pilih `database/database.sql` -> Go.
   (Otomatis membuat database `web_programming_1`.)
4. Buka http://localhost/afteruts/
5. Login: **admin** / **admin123**

## Jika MySQL kamu pakai password
Edit `config/koneksi.php` (`$db_user`, `$db_pass`).

## Sudah punya tabel mahasiswa dari sesi lama?
Jangan import SQL. Cukup jalankan:

    ALTER TABLE mahasiswa
      ADD foto VARCHAR(255) NULL,
      ADD audio VARCHAR(255) NULL,
      ADD dokumen VARCHAR(255) NULL;

Pastikan juga ada tabel `users` (lihat `database/database.sql`).

## Struktur
- `crud/` : CRUD Mahasiswa lama (teks) - tetap ada
- `crud-media/` : CRUD Media baru (foto, audio, PDF)
- `proses/crud-media/` : tambah, update, hapus (upload + cleanup file)
- `config/media_helper.php` : uploadMedia() dan hapusMediaJikaAda()
- `assets/js/media.js` : preview, validasi client-side, confirm, search
- `uploads/` : tempat file fisik (images, audio, documents)
- `crud-media/index_bootstrap.php` : UI daftar media versi Bootstrap 5.3 (Sesi 11C)
- `crud-media/index_tailwind.php` : UI daftar media versi Tailwind CSS (Sesi 11D)
- `includes/` : navbar bersama (`navbar_bootstrap.php`, `navbar_tailwind.php`) + daftar menu (`nav_items.php`)
- `assets/css/custom.css` : custom CSS khusus versi Bootstrap
- `CATATAN-SESI-11.md` : ringkasan konsep Bootstrap vs Tailwind + padanan CSS native

## Troubleshooting singkat
- `Class "finfo" not found` -> aktifkan `extension=fileinfo` di php.ini, restart Apache.
- File > 2 MB gagal -> cek `upload_max_filesize` dan `post_max_size` di php.ini.
- Redirect ke login terus -> project harus ada di dalam folder `www` Laragon.
