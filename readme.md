# Repository project SIAKAD untuk kelompok 5:
1. Kahfi
2. Reinaldo
3. Bunga
4. Lili
5. Febrian

## Pengaturan database lokal

Gunakan database `siakad_rbac` yang sudah berisi tabel SIAKAD. Migrasi di repo ini hanya menambahkan tabel untuk pencatatan percobaan login.

Konfigurasi bersama memakai MySQL di port `3307`. Jika MySQL di laptopmu memakai port `3306`, buat `config/db-local.php` dengan isi berikut.

```php
<?php

return [
    'dsn' => 'mysql:host=localhost;port=3306;dbname=siakad_rbac',
];
```

File lokal ini diabaikan Git. Jika perlu, tambahkan `username` dan `password` hanya di file tersebut. Web dan perintah Yii memakai pengaturan yang sama.

Setelah mengambil pembaruan, jalankan `php yii migrate` dari folder proyek dan periksa daftar migrasi sebelum menyetujui. Jika tabel `login_attempts` sudah ada, migrasi memeriksa nama kolom tanpa mengubah tabel atau datanya. Pastikan kolom `attempted_at` terisi otomatis dengan waktu database.
