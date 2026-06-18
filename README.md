Projek UAS Sistem Informasi
Kelompok 3
- Illiza Khairamisa (2408107010017)

# 🌿 SeLangkah
### Sistem Informasi Wisata Hidden Gem Aceh Berbasis AI

> Menemukan hidden gem Indonesia, satu langkah lebih dekat.

---

## 📖 Deskripsi

SeLangkah adalah sistem informasi berbasis web yang dirancang untuk membantu wisatawan menemukan destinasi wisata tersembunyi di Aceh yang belum banyak dikenal. Platform ini hadir sebagai alternatif dari platform wisata konvensional yang cenderung hanya menampilkan destinasi populer.

Nama **SeLangkah** lahir dari dua kata: **Sela** (celah atau sesuatu yang tersembunyi) dan **Langkah** (perjalanan). Keduanya membawa pesan sederhana: destinasi tersembunyi Aceh bisa lebih mudah ditemukan hanya dalam satu langkah.

---

## 🎯 Tujuan Pengembangan

- Menyediakan platform digital khusus untuk mendokumentasikan dan mempromosikan destinasi wisata hidden gem di Aceh
- Membantu memperkenalkan potensi wisata dan mendorong pertumbuhan ekonomi disekitar destinasi.
- Mengintegrasikan kecerdasan buatan (AI) untuk menghasilkan narasi kisah budaya dan sejarah setiap destinasi secara otomatis
- Memberi ruang bagi komunitas untuk ikut berkontribusi mengajukan destinasi tersembunyi yang mereka temukan
- Menerapkan optimasi SEO on-page agar konten destinasi mudah ditemukan melalui mesin pencari

---

## ✨ Fitur yang Tersedia

### Untuk Semua Pengguna
- **Smart Discovery Dashboard** — kurasi hidden gem berdasarkan kategori (Alam, Budaya, Petualangan, Religi)
- **Pencarian Teks Bebas** — cari destinasi dengan mengetik deskripsi keinginan secara bebas
- **Detail Destinasi Lengkap** — koordinat, cara akses, waktu terbaik, tips lokal, tombol simpan & bagikan
- **AI Heritage Storytelling** — narasi kisah budaya dan sejarah dihasilkan otomatis oleh AI dengan efek typewriter
- **Bagikan Destinasi** — berbagi ke media sosial atau salin link otomatis

### Untuk Pengguna yang Login
- **Register & Login** — autentikasi dengan password hashing
- **Simpan Favorit** — destinasi tersimpan permanen di akun pribadi
- **Kelola Favorit** — lihat dan hapus dari daftar favorit
- **Community Submission** — ajukan destinasi tersembunyi baru untuk diverifikasi admin

### Untuk Admin
- **Dashboard Statistik** — total destinasi, kategori, pengguna, dan favorit
- **Kelola Destinasi** — CRUD lengkap dengan upload foto
- **Kelola Kategori** — tambah dan hapus kategori wisata
- **Kelola Pengguna** — lihat dan kelola akun pengguna terdaftar
- **Review Submission** — setujui atau tolak pengajuan destinasi dari komunitas

---

## 🛠️ Teknologi yang Digunakan

| Komponen | Teknologi |
|---|---|
| Backend | PHP Native |
| Database | MySQL |
| Frontend | HTML5, CSS3, JavaScript |
| CSS Framework | Bootstrap 5 |
| AI Integration | Groq API (LLaMA 3.1-8b-instant) |
| Development Server | Laragon |
| Version Control | Git & GitHub |

---

## 🗄️ Struktur Database

Database: `selangkah_db`

| Tabel | Deskripsi |
|---|---|
| `destinasi` | Data destinasi hidden gem (nama, slug, deskripsi, koordinat, kategori, dll) |
| `kategori` | Kategori wisata (Alam, Budaya, Petualangan, Religi) |
| `users` | Akun pengguna yang terdaftar |
| `admin` | Akun admin (terpisah dari tabel users) |
| `favorit` | Relasi antara pengguna dan destinasi yang disimpan |
| `submission` | Pengajuan destinasi baru dari komunitas |

### Relasi Antar Tabel
```
destinasi ──< favorit >── users
destinasi ── kategori
submission >── users
admin (berdiri sendiri)
```

---

## ⚙️ Panduan Instalasi

### Prasyarat
- [Laragon](https://laragon.org/download/) (sudah include PHP & MySQL)
- Browser modern (Chrome, Firefox, Edge)

### Langkah Instalasi

**1. Clone repository ini**
```bash
git clone https://github.com/illiza-24/SeLangkah-UAS-SI.git
```

**2. Pindahkan folder ke direktori Laragon**
```
C:\laragon\www\selangkah
```

**3. Import database**
- Buka Laragon → klik **Start All**
- Buka terminal Laragon → ketik:
```bash
mysql -u root
```
- Buat database dan import:
```sql
CREATE DATABASE selangkah_db;
USE selangkah_db;
SOURCE C:/laragon/www/selangkah/database/selangkah.sql;
```

**4. Konfigurasi koneksi database**

Buka `config/database.php` dan sesuaikan:
```php
$host = 'localhost';
$dbname = 'selangkah_db';
$username = 'root';
$password = '';
```

**5. Tambahkan API key Groq**

Daftar gratis di [console.groq.com](https://console.groq.com), buat API key, lalu buka `includes/storytelling.php` dan ganti:
```php
$api_key = '';
```

**6. Jalankan aplikasi**

Pastikan Laragon menyala, lalu buka browser dan akses:
```
http://localhost/selangkah
```

---

## 🔑 Akun Default

| Role | Email | Password |
|---|---|---|
| Admin | adminselangkah2@gmail.com | adminselangkah |

> **Catatan:** Segera ganti password setelah pertama kali login.

---

## 📁 Struktur Folder

```
selangkah/
├── admin/
│   ├── index.php          # Dashboard admin
│   ├── destinasi.php      # Kelola destinasi
│   ├── kategori.php       # Kelola kategori
│   ├── users.php          # Kelola pengguna
│   ├── submission.php     # Review pengajuan
│   ├── login.php
│   └── logout.php
├── assets/
│   ├── css/style.css      # Stylesheet utama
│   ├── js/main.js         # JavaScript utama
│   └── img/               # Foto destinasi & placeholder
├── config/
│   └── database.php       # Konfigurasi koneksi database
├── database/
│   └── selangkah.sql      # File SQL untuk import database
├── includes/
│   ├── header.php         # Header + SEO meta tags
│   ├── navbar.php         # Navigasi
│   ├── footer.php         # Footer
│   ├── favorit_action.php # Proses simpan/hapus favorit
│   └── storytelling.php   # Integrasi Groq API
├── pages/
│   ├── login.php          # Login (user & admin)
│   ├── register.php       # Registrasi pengguna
│   ├── logout.php
│   ├── jelajah.php        # Halaman pencarian
│   ├── detail.php         # Detail destinasi
│   ├── favorit.php        # Daftar favorit
│   └── submission.php     # Form pengajuan destinasi
└── index.php              # Halaman beranda
```

```
📸 Screenshot Tampilan Aplikasi
_Sudah disertakan semuanya di dalam ppt yang dikumpulkan di e-learning_
