# 💸 Personal Finance Tracker - PHP Native

**Tugas Mata Kuliah Pemrograman Web Lanjut**

Aplikasi ini adalah sistem pencatatan keuangan pribadi berbasis web yang dibangun menggunakan PHP Native (tanpa framework) dan MySQL. Proyek ini merupakan tugas akhir kuliah dengan fokus pada pemahaman konsep web dinamis, CRUD, autentikasi, dan manajemen data user.


## Fitur

- **Autentikasi User**: Registrasi dan login dengan validasi keamanan
- **Manajemen Transaksi**: Tambah, edit, hapus, dan lihat transaksi keuangan
- **Laporan Keuangan**: Ringkasan pemasukan, pengeluaran, dan saldo
- **Keamanan**: Proteksi terhadap SQL injection, XSS, dan CSRF
- **Responsive Design**: Tampilan yang responsif untuk berbagai perangkat

## Persyaratan Sistem

- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi / MariaDB 10.3 atau lebih tinggi
- Web server (Apache/Nginx)
- Browser modern dengan dukungan JavaScript

## Instalasi

1. **Clone atau download proyek ini**
   ```bash
   git clone [repository-url]
   cd personal-finance-tracker
   ```

2. **Setup Database**
   - Buat database MySQL baru
   - Import file `finance_tracker.sql` ke database:
   ```sql
   mysql -u root -p finance_tracker < finance_tracker.sql
   ```

3. **Konfigurasi Database**
   - Edit file `config/database.php`
   - Sesuaikan pengaturan koneksi database:
   ```php
   $host     = "localhost";
   $username = "root";
   $password = "your_password";
   $database = "finance_tracker";
   ```

4. **Setup Web Server**
   - Pastikan folder proyek dapat diakses melalui web server
   - Untuk XAMPP: letakkan di folder `htdocs`
   - Untuk WAMP: letakkan di folder `www`

5. **Akses Aplikasi**
   - Buka browser dan akses: `http://localhost/personal-finance-tracker`

## Struktur Proyek

```
personal-finance-tracker/
├── assets/
│   ├── css/
│   │   └── style.css          # Stylesheet utama
│   └── js/
│       └── script.js          # JavaScript functions
├── config/
│   ├── database.php           # Konfigurasi database
│   └── security.php           # Fungsi-fungsi keamanan
├── pages/
│   ├── dashboard.php          # Halaman utama
│   ├── login.php              # Halaman login
│   ├── register.php           # Halaman registrasi
│   ├── tambah_transaksi.php   # Form tambah transaksi
│   ├── edit_transaksi.php     # Form edit transaksi
│   └── laporan.php            # Halaman laporan
├── process/
│   ├── login_process.php      # Proses login
│   ├── register_process.php   # Proses registrasi
│   ├── tambah_process.php     # Proses tambah transaksi
│   ├── edit_process.php       # Proses edit transaksi
│   ├── hapus_process.php      # Proses hapus transaksi
│   └── logout.php             # Proses logout
├── finance_tracker.sql        # Database schema
├── index.php                  # Entry point
└── README.md                  # Dokumentasi
```

## Fitur Keamanan

### Keamanan yang Diimplementasikan:

1. **SQL Injection Prevention**
   - Menggunakan prepared statements untuk semua query database
   - Validasi dan sanitasi input

2. **XSS Protection**
   - Output escaping menggunakan `htmlspecialchars()`
   - Validasi input yang ketat

3. **CSRF Protection**
   - Token CSRF untuk form yang sensitif
   - Validasi token pada setiap request

4. **Session Security**
   - Session regeneration berkala
   - HTTPOnly cookies
   - Session timeout

5. **Input Validation**
   - Validasi tipe data
   - Panjang maksimum input
   - Format validation (tanggal, email, dll)

6. **Authorization**
   - Pemeriksaan kepemilikan data sebelum edit/delete
   - Session-based authentication

7. **Rate Limiting**
   - Proteksi terhadap brute force attacks
   - Pembatasan request per IP

## Penggunaan

### Registrasi dan Login
1. Klik "Daftar" untuk membuat akun baru
2. Masukkan username dan password (minimal 6 karakter)
3. Login dengan kredensial yang telah dibuat

### Mengelola Transaksi
1. Di dashboard, klik "Tambah Transaksi"
2. Pilih jenis transaksi (Pemasukan/Pengeluaran)
3. Isi tanggal, deskripsi, dan jumlah
4. Klik "Simpan"

### Melihat Laporan
1. Klik "Laporan" di menu dashboard
2. Lihat ringkasan total pemasukan, pengeluaran, dan saldo

### Edit/Hapus Transaksi
1. Di dashboard, klik "Edit" pada transaksi yang ingin diubah
2. Atau klik "Hapus" untuk menghapus transaksi

## Kontribusi

Untuk berkontribusi pada proyek ini:

1. Fork repository
2. Buat branch untuk fitur baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

## Tips Keamanan Tambahan

### Untuk Production:

1. **Gunakan HTTPS**
   - Set `session.cookie_secure = 1`
   - Update konfigurasi SSL

2. **Environment Variables**
   - Simpan kredensial database di environment variables
   - Jangan hardcode password

3. **Error Handling**
   - Disable error reporting di production
   - Implementasikan logging yang proper

4. **Backup Database**
   - Jadwalkan backup otomatis
   - Test restore procedure

5. **Update Dependencies**
   - Update PHP dan MySQL secara berkala
   - Monitor security advisories

## Troubleshooting

### Masalah Umum:

1. **Error koneksi database**
   - Periksa kredensial di `config/database.php`
   - Pastikan MySQL service berjalan

2. **Session tidak berfungsi**
   - Periksa permission folder session
   - Pastikan session.save_path dapat diwrite

3. **CSS/JS tidak load**
   - Periksa path file di HTML
   - Pastikan file permission correct

## License

Proyek ini dibuat untuk tujuan edukasi dan pembelajaran.

## Support

Jika mengalami masalah atau memiliki pertanyaan, silakan buat issue di repository ini.

## ✍️ Dibuat Oleh
Nama: Dwi Rahman Noor Haqi

Nim: A11.2018.10921

Mata Kuliah: Pemrograman Web Lanjut
