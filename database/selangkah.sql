-- Tabel kategori
CREATE TABLE kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  slug VARCHAR(100) NOT NULL UNIQUE,
  deskripsi TEXT,
  icon VARCHAR(50),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel destinasi
CREATE TABLE destinasi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(200) NOT NULL,
  slug VARCHAR(200) NOT NULL UNIQUE,
  deskripsi TEXT,
  kategori_id INT,
  kabupaten VARCHAR(100),
  koordinat_lat DECIMAL(10,8),
  koordinat_lng DECIMAL(11,8),
  cara_akses TEXT,
  waktu_terbaik VARCHAR(200),
  tips_lokal TEXT,
  foto_utama VARCHAR(255),
  status ENUM('aktif','nonaktif') DEFAULT 'aktif',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (kategori_id) REFERENCES kategori(id)
);

-- Tabel umkm
CREATE TABLE umkm (
  id INT AUTO_INCREMENT PRIMARY KEY,
  destinasi_id INT,
  nama VARCHAR(200) NOT NULL,
  jenis VARCHAR(100),
  deskripsi TEXT,
  kontak VARCHAR(100),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (destinasi_id) REFERENCES destinasi(id)
);

-- Tabel users
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel favorit
CREATE TABLE favorit (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  destinasi_id INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (destinasi_id) REFERENCES destinasi(id)
);

-- Tabel admin
CREATE TABLE admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('superadmin','admin') DEFAULT 'admin',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Data kategori awal
INSERT INTO kategori (nama, slug, deskripsi, icon) VALUES
('Wisata Alam', 'wisata-alam', 'Destinasi alam tersembunyi yang belum banyak dikenal', 'fa-mountain'),
('Wisata Budaya', 'wisata-budaya', 'Tempat bersejarah dan kaya nilai budaya lokal', 'fa-landmark'),
('Wisata Petualangan', 'wisata-petualangan', 'Destinasi untuk jiwa-jiwa petualang', 'fa-hiking'),
('Wisata Religi', 'wisata-religi', 'Tempat ziarah dan wisata religi tersembunyi', 'fa-mosque');

-- Akun admin default
INSERT INTO admin (nama, email, password, role) VALUES
('Admin SeLangkah', 'admin@selangkah.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'superadmin');