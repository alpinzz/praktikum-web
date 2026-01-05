# Sistem Booking Ruangan Kampus

Website booking ruangan kampus yang dinamis dan lengkap, dibangun menggunakan PHP Native, MySQL, dan arsitektur MVC sederhana.

## Fitur

### 1. Autentikasi

- Login admin dengan session management
- Password di-hash menggunakan `password_hash`
- Session regeneration saat login

### 2. Pengguna / User

- **Halaman Beranda**: Landing section modern dengan daftar ruangan dan status real-time
- **Daftar Ruangan**: Form cek ketersediaan ruangan berdasarkan tanggal dan jam
- **Booking Ruangan**: Form booking lengkap dengan validasi

### 3. Dashboard Admin

- **Manajemen Ruangan**: CRUD (Create, Read, Update, Delete) ruangan
- **Validasi Booking**: Melihat, menerima, dan menolak booking

## Teknologi

- PHP Native
- MySQL
- Arsitektur MVC sederhana
- HTML + CSS murni + JavaScript vanilla
- PDO dengan prepared statements untuk keamanan

## Instalasi

### 1. Persyaratan

- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Web server (Apache/Nginx) atau PHP built-in server
- Extension PHP: PDO, PDO_MySQL

### 2. Setup Database

1. Buat database MySQL:

```sql
CREATE DATABASE booking_ruangan;
```

2. Import file `database.sql`:

```bash
mysql -u root -p booking_ruangan < database.sql
```

Atau melalui phpMyAdmin:

- Buka phpMyAdmin
- Pilih database `booking_ruangan`
- Klik tab "Import"
- Pilih file `database.sql` dan klik "Go"

### 3. Konfigurasi Database

Edit file `config/database.php` jika diperlukan:

```php
private $host = 'localhost';
private $db_name = 'booking_ruangan';
private $username = 'root';
private $password = '';
```

### 3.1. Konfigurasi Base URL

Edit file `config/config.php` untuk menyesuaikan base URL sesuai dengan lokasi project:

```php
// Jika project di http://localhost/sibora/, maka:
public static $base_url = '/sibora';

// Jika project di root http://localhost/, maka:
public static $base_url = '';
```

### 4. Menjalankan Aplikasi

#### Menggunakan PHP Built-in Server:

```bash
php -S localhost:8000 -t .
```

#### Menggunakan XAMPP/WAMP/Laragon:

1. Copy folder project ke `htdocs` (XAMPP) atau `www` (Laragon)
2. Akses melalui browser: `http://localhost/sibora/`

### 5. Login Admin Default

- **Email**: admin@kampus.ac.id
- **Password**: admin123

## Struktur Folder

```
project/
│── index.php                 # Front controller
│── database.sql              # Database schema & sample data
│── config/
│   └── database.php          # Database configuration
│── controllers/
│   ├── AuthController.php    # Authentication controller
│   ├── RoomController.php    # Room management controller
│   ├── BookingController.php # Booking controller
│   └── AdminController.php   # Admin dashboard controller
│── models/
│   ├── User.php              # User model
│   ├── Room.php              # Room model
│   └── Booking.php           # Booking model
│── views/
│   ├── layout/
│   │   ├── header.php        # Header layout
│   │   └── footer.php        # Footer layout
│   ├── home.php              # Homepage
│   ├── rooms/
│   │   └── index.php         # Room list page
│   ├── booking/
│   │   └── index.php         # Booking form
│   ├── auth/
│   │   └── login.php         # Admin login
│   └── admin/
│       ├── dashboard.php     # Admin dashboard
│       ├── rooms.php         # Room management
│       └── bookings.php      # Booking validation
│── public/
│   ├── css/
│   │   └── style.css         # Main stylesheet
│   └── js/
│       └── script.js         # JavaScript functions
└── README.md
```

## Fitur Keamanan

- ✅ PDO dengan prepared statements (mencegah SQL injection)
- ✅ Password hashing menggunakan `password_hash`
- ✅ Session management dengan regeneration
- ✅ Input validation
- ✅ Validasi jam bentrok booking
- ✅ XSS protection dengan `htmlspecialchars`

## Cara Menggunakan

### Untuk Pengguna:

1. **Beranda**: Lihat daftar ruangan dan status ketersediaan
2. **Daftar Ruangan**: Cek ketersediaan ruangan pada tanggal dan jam tertentu
3. **Booking Ruangan**: Isi form booking untuk memesan ruangan

### Untuk Admin:

1. **Login**: Masuk dengan kredensial admin
2. **Dashboard**: Lihat statistik dan booking terbaru
3. **Manajemen Ruangan**: Tambah, edit, atau hapus ruangan
4. **Validasi Booking**: Terima atau tolak booking yang masuk

## Validasi Booking

Sistem akan menolak booking jika:

- Jam mulai >= jam selesai
- Ruangan sudah terbooking pada waktu yang sama (untuk booking yang sudah approved)
- Data tidak lengkap

## Catatan

- Pastikan folder `public` dapat diakses untuk CSS dan JS
- Pastikan session dapat berfungsi (cek `php.ini`)
- Untuk production, ubah password admin default
- Sesuaikan konfigurasi database sesuai environment

## Troubleshooting

### Error: "Connection error"

- Pastikan MySQL berjalan
- Cek konfigurasi database di `config/database.php`
- Pastikan database sudah dibuat dan di-import

### CSS/JS tidak muncul

- Pastikan path di `header.php` benar
- Cek apakah folder `public` dapat diakses
- Pastikan web server dikonfigurasi dengan benar

### Session tidak bekerja

- Cek `session.save_path` di `php.ini`
- Pastikan folder session dapat ditulis
- Cek permission folder

## Lisensi

Project ini dibuat untuk keperluan edukasi dan dapat digunakan secara bebas.

## Kontribusi

Silakan fork dan submit pull request untuk perbaikan atau fitur tambahan.
