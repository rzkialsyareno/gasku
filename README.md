# Gasku - Sistem Manajemen Pendataan Anggota Pangkalan Gas LPG

## Informasi Kelompok

**Kelompok 2**

- Rizki Alsyareno
- Rahmat Afrozi
- Zidan Adhitya Dafa

---

## Deskripsi Singkat Aplikasi

**Gasku** adalah aplikasi web berbasis PHP Native yang dirancang untuk memudahkan pengelolaan data anggota pangkalan gas LPG 3kg. Sistem ini menyediakan platform terpusat untuk mendaftarkan anggota, mencatat riwayat pembelian gas, serta mengelola pangkalan-pangkalan gas yang terdaftar.

Aplikasi ini memiliki dua role utama:

- **Admin**: Mengelola persetujuan pendaftaran pangkalan, aktivasi/deaktivasi pangkalan, dan monitoring seluruh sistem
- **User (Pemilik Pangkalan)**: Mengelola data anggota pelanggan, mencatat transaksi pembelian gas, dan melihat statistik pangkalan

### Fitur Utama:

- Sistem autentikasi dengan role-based access (Admin & User)
- Manajemen pendaftaran pangkalan dengan approval workflow
- CRUD data anggota pelanggan dengan validasi NIK dan KK
- Pencatatan riwayat pembelian gas dengan pembatasan jumlah tabung (Rumah Tangga: 1 tabung, Bisnis: 2 tabung)
- Dashboard statistik untuk monitoring data
- Sistem reset password melalui email
- Fitur "Remember Me" untuk login
- Notifikasi email otomatis untuk approval/rejection
- Upload dokumen lampiran saat registrasi

---

## Tujuan Sistem / Permasalahan yang Diselesaikan

### Permasalahan:

1. **Pendataan Manual**: Banyak pangkalan gas yang masih menggunakan pencatatan manual untuk data pelanggan dan transaksi, sehingga rentan terhadap kehilangan data dan kesalahan pencatatan
2. **Kesulitan Monitoring**: Pemerintah atau distributor kesulitan memantau distribusi gas subsidi dan memastikan penyaluran tepat sasaran
3. **Penyalahgunaan Subsidi**: Sulit mengontrol jumlah pembelian gas bersubsidi per anggota, sehingga berpotensi terjadi penimbunan atau penyalahgunaan
4. **Verifikasi Data**: Tidak ada validasi otomatis untuk NIK, KK, dan data identitas lainnya

### Solusi yang Ditawarkan:

1. **Digitalisasi Data**: Semua data anggota dan transaksi tersimpan digital dalam database yang aman dan terstruktur
2. **Sistem Approval**: Admin dapat memverifikasi dan menyetujui pendaftaran pangkalan baru berdasarkan dokumen yang diupload
3. **Pembatasan Otomatis**: Sistem secara otomatis membatasi jumlah pembelian berdasarkan kategori anggota (Rumah Tangga/Bisnis)
4. **Monitoring Terpusat**: Dashboard memberikan statistik dan laporan untuk memudahkan pengawasan
5. **Notifikasi Real-time**: Email otomatis dikirim untuk setiap perubahan status (approval, rejection, aktivasi/deaktivasi)
6. **Riwayat Lengkap**: Semua transaksi tercatat dengan timestamp untuk audit trail

---

## Teknologi yang Digunakan

### Backend:

- **PHP 8.1** (Native/Vanilla PHP dengan PSR-4 Autoloading)
- **Composer** - Dependency manager untuk PHP
- **PHPMailer 6.11** - Library untuk pengiriman email

### Database:

- **MySQL** - Relational Database Management System

### Frontend:

- **HTML5** - Struktur halaman
- **CSS3** - Styling (dengan framework utility)
- **JavaScript (Vanilla)** - Interaktivitas dan AJAX requests

### Server:

- **Apache** - Web server dengan mod_rewrite
- **SMTP (Gmail)** - Email service untuk notifikasi

### Arsitektur:

- **MVC Pattern** (Model-View-Controller)
  - Controllers: Menangani logic bisnis
  - Views: Template rendering
  - Services: Database, Session, Mailer, Token management
  - Middleware: Authentication guard
  - Helpers: View rendering dan URL management

### Security Features:

- Password hashing dengan `password_hash()` (Bcrypt)
- Token-based password reset dengan expiration
- CSRF protection ready
- Session management
- Input validation & sanitization
- SQL injection prevention (Prepared Statements)

---

## Cara Menjalankan Aplikasi

### 1. Instalasi

#### Prasyarat:

- PHP >= 8.0
- MySQL >= 5.7
- Composer
- Apache/Nginx dengan mod_rewrite enabled
- Extension PHP: `pdo_mysql`, `fileinfo`, `openssl`

#### Langkah Instalasi:

```bash
# 1. Clone atau download project
cd /path/to/your/webserver/htdocs

# 2. Install dependencies dengan Composer
composer install

# 3. Buat database MySQL
mysql -u root -p
CREATE DATABASE gasku_db;
EXIT;

# 4. Import database schema
mysql -u root -p gasku_db < gasku.sql
```

### 2. Konfigurasi

#### Edit file `.env`:

```env
APP_NAME=Gasku
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost/gas

TIMEZONE=Asia/Jakarta

# Konfigurasi Database
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gasku_db
DB_USERNAME=root
DB_PASSWORD=your_password

# Konfigurasi Email (SMTP Gmail)
MAIL_DRIVER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_FROM_ADDRESS=your_email@gmail.com
MAIL_FROM_NAME="Gasku"
```

**Catatan untuk Email:**

- Gunakan Gmail App Password (bukan password akun biasa)
- Cara membuat App Password: Google Account > Security > 2-Step Verification > App passwords

#### Konfigurasi Apache (.htaccess sudah tersedia):

Pastikan `mod_rewrite` enabled:

```bash
# Ubuntu/Debian
sudo a2enmod rewrite
sudo systemctl restart apache2

# Edit Virtual Host jika diperlukan
# Pastikan AllowOverride All
```

#### Set Permission (Linux/Mac):

```bash
chmod -R 755 storage/
chmod -R 755 public/storage/
chown -R www-data:www-data storage/
```

### 3. Menjalankan Aplikasi

#### Menggunakan PHP Built-in Server (Development):

```bash
cd public
php -S localhost:8000
```

Akses aplikasi: `http://localhost:8000`

#### Menggunakan Apache/Nginx (Production):

1. Set document root ke folder `public/`
2. Akses aplikasi melalui domain/virtual host yang sudah dikonfigurasi

**Contoh Virtual Host Apache:**

```apache
<VirtualHost *:80>
    ServerName gasku.local
    DocumentRoot "/path/to/gas/public"

    <Directory "/path/to/gas/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

3. Tambahkan ke `/etc/hosts` (untuk local development):

```
127.0.0.1 gasku.local
```

4. Akses: `http://gasku.local`

---

## Akun Demo

### Admin:

```
Username: admin
Password: Admin123!
```

**Role Admin dapat:**

- Melihat dan menyetujui/menolak pendaftaran pangkalan baru
- Mengaktifkan/menonaktifkan pangkalan
- Melihat statistik seluruh sistem
- Mengelola seluruh pangkalan terdaftar

### User (Pangkalan):

Silakan daftar akun baru melalui halaman registrasi.

**Role User dapat:**

- Mengelola data anggota pelanggan (CRUD)
- Mencatat transaksi pembelian gas
- Melihat riwayat pembelian
- Melihat statistik pangkalan
- Mengelola profil

---

## Link Deployment

**Live Demo:** [https://gasku.whoisrzki.id/](https://gasku.whoisrzki.id/)

---

## Screenshot Aplikasi

### Halaman Login

![Halaman Login](screenshoot/login.png)

### Halaman Register

![Halaman Register](screenshoot/register.png)

### Halaman Forgot Password

![Halaman Forgot Password](screenshoot/forgot.png)

### Dashboard Admin

![Dashboard Admin](screenshoot/homeadmin.png)

### Dashboard User (Pemilik Pangkalan)

![Dashboard User](screenshoot/homeuser.png)

---

## Catatan Tambahan

### Keterbatasan Sistem:

1. **Validasi NIK/KK**: Sistem hanya memvalidasi format (16 digit angka), tidak terkoneksi dengan database Dukcapil untuk validasi keaslian
2. **Pembatasan Stok**: Sistem belum mengelola stok gas di pangkalan, hanya mencatat transaksi
3. **Laporan/Export**: Fitur export data ke Excel/PDF belum tersedia
4. **Payment Gateway**: Belum terintegrasi dengan sistem pembayaran digital

### Fitur yang Belum Selesai:

- Export laporan ke PDF/Excel

### Petunjuk Penggunaan Khusus:

#### Untuk Admin:

1. Login dengan akun admin
2. Di dashboard, akan muncul daftar pengajuan pangkalan baru (status pending)
3. Klik "Lihat Dokumen" untuk melihat lampiran yang diupload
4. Klik "Setujui" atau "Tolak" - sistem akan mengirim email notifikasi otomatis
5. Di menu "Kelola Pangkalan", admin dapat mengaktifkan/menonaktifkan pangkalan

#### Untuk User (Pemilik Pangkalan):

1. **Registrasi**: Daftar akun baru dengan NIP (16 digit), email, username, dan upload dokumen pendukung
2. **Waiting Approval**: Tunggu admin menyetujui pendaftaran (akan dapat email notifikasi)
3. **Login**: Setelah disetujui, login dengan kredensial yang didaftarkan
4. **Kelola Anggota**:
   - Tambah data anggota pelanggan dengan NIK, KK, RT, alamat, dan WA
   - Pilih kategori: Rumah Tangga (max 1 tabung) atau Bisnis (max 2 tabung)
5. **Catat Pembelian**:
   - Pilih anggota dari dropdown
   - Masukkan jumlah tabung (sistem akan validasi sesuai kategori)
   - Pilih tanggal dan waktu pembelian
6. **Lihat Riwayat**: Cek riwayat pembelian di menu "Riwayat Pembelian"

#### Penting:

- **Email Notifikasi**: Pastikan konfigurasi SMTP benar agar email approval/rejection terkirim
- **Upload Dokumen**: Format yang diterima: PDF, JPG, PNG (max 5MB)
- **Password**: Harus minimal 8 karakter, mengandung huruf besar, huruf kecil, angka, dan karakter spesial
- **Remember Me**: Jika dicentang saat login, session akan bertahan 30 hari

### Troubleshooting:

- **Error 500**: Cek permission folder `storage/` dan `public/storage/`
- **Email tidak terkirim**: Pastikan SMTP credentials benar dan less secure apps enabled (untuk Gmail gunakan App Password)
- **Database connection failed**: Cek konfigurasi database di file `.env`
- **404 Not Found**: Pastikan mod_rewrite Apache enabled dan `.htaccess` berfungsi

---

## Keterangan Tugas

Project **Gasku** ini dibuat untuk memenuhi tugas **Final Project** mata kuliah **Rekayasa Perangkat Lunak**.

**Dosen Pengampu:**
_DILA NURLAILA, M.Kom_

---

## Struktur Database

### Tabel: `users`

Menyimpan data pengguna (admin dan pemilik pangkalan)

### Tabel: `anggota`

Menyimpan data anggota/pelanggan pangkalan

### Tabel: `riwayat_pembelian`

Menyimpan transaksi pembelian gas

### Tabel: `password_resets`

Menyimpan token reset password (dengan expiration)

---

## Kontak & Support

Untuk pertanyaan atau issue, silakan hubungi:

- Email: rizkialsyareno2@gmail.com
- Website: https://gasku.whoisrzki.id

---

**© 2025 Gasku - Kelompok 2 | Rekayasa Perangkat Lunak**
