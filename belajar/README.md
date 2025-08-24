# Balai Desa Database System

Sistem database sederhana untuk Balai Desa dengan fitur autentikasi, dashboard, dan pengelolaan data bantuan sosial.

## Fitur

- ✅ Login dan Register dengan username/password
- ✅ Dashboard dengan menu navigasi
- ✅ Proteksi session untuk halaman yang memerlukan login
- ✅ Redirect otomatis setelah login ke dashboard
- ✅ Logout dengan penghapusan session
- ✅ **Form pendaftaran bantuan sosial** dengan validasi
- ✅ **Database storage** untuk data bantuan sosial
- ✅ **Halaman data bantuan** dengan status management
- ✅ **Validasi NIK** (16 digit, unique)

## Instalasi

1. **Pastikan XAMPP sudah terinstall dan Apache + MySQL berjalan**

2. **Buat database baru di phpMyAdmin:**
   - Buka http://localhost/phpmyadmin
   - Buat database baru dengan nama `buku_tamu`

3. **Import struktur tabel:**
   - Jalankan file `create_bantuan_table.sql` di phpMyAdmin
   - Atau copy-paste isi file tersebut ke SQL tab

4. **Konfigurasi database:**
   - Edit file `service/database.php` jika diperlukan
   - Sesuaikan username, password, dan nama database

## Struktur Database

### Tabel `users` (untuk login)
```sql
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Tabel `bantuan_sosial` (untuk data bantuan)
```sql
CREATE TABLE bantuan_sosial (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nik VARCHAR(16) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    rt VARCHAR(2) NOT NULL,
    rw VARCHAR(2) NOT NULL,
    tempat_lahir VARCHAR(100) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    golongan ENUM('1', '2', '3', '4', '5') NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

## Penggunaan

### Default Login
- **Username:** admin
- **Password:** admin123

### Cara Login
1. Buka http://localhost/belajar/
2. Klik tombol "Login"
3. Masukkan username dan password
4. Setelah berhasil, akan redirect ke dashboard

### Dashboard
Dashboard berisi menu-menu:
- 📊 **FORM BANTUAN** - Form pendaftaran bantuan sosial
- 📁 **DATA BANTUAN** - Lihat dan kelola data bantuan
- 👨‍👩‍👧‍👦 DATA DHUAFA (coming soon)
- 📸 DOKUMENTASI (coming soon)

### Form Bantuan Sosial
1. Klik menu "FORM BANTUAN" di dashboard
2. Isi formulir dengan data lengkap:
   - NIK (16 digit, harus unik)
   - Nama lengkap
   - RT/RW
   - Tempat dan tanggal lahir
   - Golongan bantuan
3. Klik "Simpan Data"
4. Data akan tersimpan ke database

### Data Bantuan
1. Klik menu "DATA BANTUAN" di dashboard
2. Lihat semua data yang sudah didaftarkan
3. Update status bantuan (Menunggu/Diterima/Ditolak)
4. Tambah data baru dengan tombol "+ Tambah Data"

### Logout
- Klik tombol "Logout" di pojok kanan atas dashboard
- Session akan dihapus dan kembali ke halaman utama

## Struktur File

```
belajar/
├── index.php                    # Halaman utama (redirect ke login jika sudah login)
├── login.php                    # Halaman login
├── register.php                 # Halaman register
├── layout/
│   ├── BALAI_DESA.php          # Dashboard utama (setelah login)
│   ├── form_bantuan.php        # Form pendaftaran bantuan sosial
│   ├── data_bantuan.php        # Halaman data bantuan
│   ├── header.html             # Header website
│   └── footer.html             # Footer website
├── service/
│   └── database.php            # Konfigurasi database
├── create_bantuan_table.sql    # Script pembuatan tabel bantuan
└── README.md                   # Dokumentasi ini
```

## Keamanan

- ✅ Menggunakan prepared statements untuk mencegah SQL injection
- ✅ Validasi input username dan password
- ✅ Session management yang aman
- ✅ Redirect otomatis untuk user yang sudah login
- ✅ Proteksi halaman dashboard dan form
- ✅ Validasi NIK (16 digit, unique constraint)
- ✅ Sanitasi output HTML

## Fitur Form Bantuan

- **Validasi NIK**: Harus 16 digit angka dan unik
- **Validasi Input**: Semua field required
- **Status Management**: Pending, Approved, Rejected
- **Data Persistence**: Tersimpan di database MySQL
- **User Experience**: Form validation, success/error messages
- **Responsive Design**: Menggunakan Tailwind CSS

## Catatan

- Password disimpan dalam bentuk plain text (untuk development)
- Untuk production, gunakan password hashing (bcrypt, argon2)
- Pastikan folder `layout/` tidak bisa diakses langsung dari browser
- Backup database secara berkala
- NIK bersifat unik, tidak boleh ada duplikasi

## Troubleshooting

**Error "koneksi database rusak":**
- Pastikan MySQL berjalan di XAMPP
- Cek konfigurasi di `service/database.php`
- Pastikan database `buku_tamu` sudah dibuat

**Tidak bisa login:**
- Pastikan tabel `users` sudah dibuat
- Cek apakah ada user dengan username yang dimasukkan
- Pastikan password sesuai

**Form bantuan tidak bisa submit:**
- Pastikan tabel `bantuan_sosial` sudah dibuat
- Cek apakah ada error di console browser
- Pastikan semua field required terisi

**NIK sudah terdaftar:**
- NIK bersifat unik, gunakan NIK yang berbeda
- Atau hapus data lama dengan NIK yang sama

**Session tidak tersimpan:**
- Pastikan folder memiliki permission write
- Cek apakah cookies diaktifkan di browser
