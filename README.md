# CI4 Client

Project ini merupakan aplikasi berbasis CodeIgniter 4 yang digunakan untuk mengelola data client melalui REST API.

---

## 🚀 Cara Menjalankan Project

### 1. Clone Repository
git clone https://github.com/Farrelaudric/ci4-client.git

### 2. Masuk ke Folder Project
cd ci4-client

### 3. Install Dependency
composer install

### 4. Copy File Environment
cp env .env

### 5. Konfigurasi Environment
- Buka file `.env`
- Atur bagian berikut:
DB_DATABASE=nama_database
DB_USERNAME=root
DB_PASSWORD=

### 6. Jalankan Server
php spark serve

### 7. Akses di Browser
http://localhost:8080

---

## 📌 Kebutuhan Sistem
- PHP 8.1 atau lebih baru
- Composer
- MySQL / MariaDB

---

## ✨ Fitur
- CRUD data client
- REST API