# Cara Menjalankan Aplikasi

## Kebutuhan

- XAMPP dengan PHP 8.x (ekstensi cURL aktif) dan MySQL/MariaDB
- API key Groq gratis dari https://console.groq.com (opsional, hanya untuk fitur AI)

## 1. Ambil kode

Buka terminal di folder `C:\xampp\htdocs`, lalu jalankan:

```
git clone https://github.com/serenceee/daily-journal-ai-cinta-pbw.git
```

## 2. Import database

1. Nyalakan Apache dan MySQL di XAMPP.
2. Buka http://localhost/phpmyadmin, buat database `webdailyjournal`.
3. Pilih database itu, buka tab Import, lalu pilih `database.sql`.

## 3. Atur koneksi

Sesuaikan host, username, password, dan nama database di `koneksi.php`.
Untuk XAMPP bawaan tidak perlu diubah.

## 4. Atur API key

1. Copy `ai_config.example.php`, beri nama `ai_config.php`.
2. Isi `$ai_key` dengan API key Groq.

File `ai_config.php` tidak ikut ke GitHub. Tanpa file ini aplikasi tetap
berjalan, tag dan mood bisa diisi manual lewat tombol edit.

## 5. Atur password admin

1. Buat hash: `C:/xampp/php/php.exe -r "echo password_hash('passwordbaru', PASSWORD_DEFAULT);"`
2. Tempel hasilnya ke kolom `password` di tabel `user`.

## 6. Buka aplikasi

- Halaman publik: http://localhost/daily-journal-ai-cinta-pbw/
- Halaman admin: http://localhost/daily-journal-ai-cinta-pbw/login.php (username `admin`)
