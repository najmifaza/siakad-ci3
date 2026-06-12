# SIAKAD Sederhana - Sistem Informasi Akademik

Aplikasi Sistem Informasi Akademik sederhana berbasis **CodeIgniter 3** dengan fitur pengelolaan mahasiswa, dosen, mata kuliah, KRS, dan nilai.

## Persyaratan

- **XAMPP** (atau web server lokal lain dengan Apache + MySQL + PHP 8.x)
- PHP 8.0 atau lebih baru
- MySQL / MariaDB

## Cara Menjalankan

### 1. Clone / Salin Project

Salin folder `siakad-ci3` ke dalam folder `htdocs` XAMPP:

```
C:\xampp\htdocs\siakad-ci3
```

### 2. Jalankan Apache & MySQL

Buka **XAMPP Control Panel**, lalu klik **Start** pada:

- Apache
- MySQL

### 3. Setup Database

1. Buka **phpMyAdmin** di http://localhost/phpmyadmin
2. Klik tab **Import**, lalu pilih file `database_setup.sql` yang ada di folder project ini
3. Klik **Go** untuk menjalankan import

> Atau melalui MySQL CLI:
>
> ```bash
> mysql -u root -e "CREATE DATABASE IF NOT EXISTS db_siakad;"
> mysql -u root db_siakad < database_setup.sql
> ```

File SQL tersebut akan otomatis membuat database `db_siakad` beserta seluruh tabel dan data awalnya.

### 4. Konfigurasi Base URL

Buka file `application/config/config.php` dan pastikan `base_url` sudah sesuai:

```php
$config['base_url'] = 'http://localhost/siakad-ci3';
```

> Sesuaikan jika folder project Anda berada di lokasi berbeda.

### 5. Konfigurasi Database (Opsional)

Jika menggunakan username/password MySQL yang berbeda, edit file `application/config/database.php`:

```php
$db['default'] = array(
    'hostname' => 'localhost',
    'username' => 'root',
    'password' => '',
    'database' => 'db_siakad',
    ...
);
```

### 6. Akses Aplikasi

Buka browser dan kunjungi:

```
http://localhost/siakad-ci3
```

Anda akan diarahkan ke halaman **login**.

## Akun Login

Berikut adalah daftar akun yang sudah disediakan beserta password-nya:

### Admin

| Username | Password   |
| -------- | ---------- |
| `admin`  | `admin123` |

### Dosen

| Username | Password |
| -------- | -------- |
| `D001`   | `D001`   |
| `D002`   | `D002`   |
| `D003`   | `D003`   |

### Mahasiswa

| Username  | Password  |
| --------- | --------- |
| `2024001` | `2024001` |
| `2024002` | `2024002` |
| `2024003` | `2024003` |
| `2024004` | `2024004` |
| `2024005` | `2024005` |

> **Catatan:** Password untuk dosen dan mahasiswa sama dengan username-nya (NIDN untuk dosen, NIM untuk mahasiswa).

## Fitur Aplikasi

### Admin

- Dashboard admin
- CRUD data mahasiswa (otomatis membuatkan akun login)
- CRUD data dosen (otomatis membuatkan akun login)
- CRUD data mata kuliah

### Dosen

- Dashboard dosen
- Melihat daftar mata kuliah
- Input dan edit nilai mahasiswa per mata kuliah

### Mahasiswa

- Dashboard mahasiswa
- Mengisi KRS (Kartu Rencana Studi) — memilih mata kuliah
- Melihat KHS (Kartu Hasil Studi) — melihat nilai yang sudah diinput dosen

## Struktur Database

| Tabel         | Keterangan                                           |
| ------------- | ---------------------------------------------------- |
| `users`       | Akun login (admin, dosen, mahasiswa)                 |
| `mahasiswa`   | Data mahasiswa (NIM, nama, jurusan, angkatan)        |
| `dosen`       | Data dosen (NIDN, nama, email)                       |
| `mata_kuliah` | Data mata kuliah (kode, nama, SKS, semester)         |
| `krs`         | Kartu Rencana Studi (relasi mahasiswa - mata kuliah) |
| `nilai`       | Nilai mahasiswa per mata kuliah                      |

## Troubleshooting

### Error: "Creation of dynamic property ... is deprecated"

Ini adalah peringatan deprecation PHP 8.2+ terhadap CodeIgniter 3. Sudah diatasi di file `index.php` dengan menonaktifkan `E_DEPRECATED`. Jika masih muncul, pastikan perubahan pada `index.php` sudah tersimpan.

### Error: "No such file or directory ... error_php.php"

Pastikan folder `application/views/errors/` beserta file template error sudah tersedia. File-file ini merupakan bagian standar dari CodeIgniter 3.

### Halaman blank / 404

Pastikan modul `mod_rewrite` Apache sudah aktif. Edit file `httpd.conf` (di `C:\xampp\apache\conf\httpd.conf`), cari baris berikut dan hapus tanda `#` di depannya:

```apache
LoadModule rewrite_module modules/mod_rewrite.so
```

Lalu restart Apache.
