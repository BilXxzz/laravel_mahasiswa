# Sistem Informasi Akademik (SIAK) - Politeknik Negeri Padang

Proyek ini adalah aplikasi web **Sistem Informasi Akademik (SIAK)** berbasis web yang dikembangkan menggunakan framework **Laravel 11** dan **Bootstrap 5**. Aplikasi ini dirancang untuk memudahkan pengelolaan data akademik pada Jurusan Teknik Informatika di Politeknik Negeri Padang (PNP), mencakup pengelolaan data mahasiswa, dosen, dan program studi secara terintegrasi.

---

## 🚀 Fitur Utama Aplikasi

Aplikasi SIAK ini dilengkapi dengan berbagai modul utama berikut:

### 1. Modul Beranda (Dashboard)
* Halaman utama penyambutan bagi pengguna sistem dengan navigasi menu yang bersih dan responsif.
* Kartu navigasi cepat (quick links) dengan ikon untuk langsung mengakses halaman Mahasiswa, Dosen, dan Program Studi.

### 2. Modul Data Mahasiswa (CRUD)
* **Daftar Mahasiswa**: Menampilkan daftar nama mahasiswa lengkap dengan kolom NIM, Nama Lengkap, IPK (Indeks Prestasi Kumulatif), dan Alamat.
* **IPK Badging**: Pewarnaan khusus pada lencana IPK berdasarkan nilai (Hijau untuk IPK tinggi $\ge 3.5$, Biru untuk IPK $\ge 3.0$, dan Kuning untuk di bawah $3.0$).
* **Tambah Mahasiswa**: Formulir untuk menambahkan mahasiswa baru dengan validasi data masukan lengkap seperti NIM (unik), Nama, Tempat/Tanggal Lahir, Email, No HP, Pilihan Program Studi, IPK, dan Alamat.
* **Edit Mahasiswa**: Fasilitas pengubahan profil data mahasiswa yang sudah terdaftar.
* **Pagination**: Pengelompokan halaman tabel secara otomatis untuk kenyamanan membaca data dalam jumlah banyak.

### 3. Modul Data Dosen
* Menampilkan daftar dosen pengajar Jurusan Teknik Informatika.
* Informasi tabel meliputi No, NIDN (Nomor Induk Dosen Nasional), Nama Lengkap, Email (dengan pintasan email klik langsung), dan Program Studi pengampu.

### 4. Modul Data Program Studi (Prodi)
* Menampilkan daftar program studi yang aktif di bawah naungan Jurusan TI.
* Informasi tabel meliputi No, Kode Prodi, Nama Program Studi, dan Kepala Program Studi (Kaprodi) yang menjabat.

---

## 🛠️ Teknologi yang Digunakan

* **Backend Framework:** Laravel 11.x (PHP 8.2+)
* **Frontend Framework:** Bootstrap 5.3 & Bootstrap Icons
* **Custom Styling:** Vanilla CSS (tema hijau sederhana untuk tugas akademik)
* **Database Engine:** MySQL / SQLite
* **ORM:** Eloquent ORM Laravel

---

## 💻 Cara Instalasi & Menjalankan Proyek

Ikuti langkah-langkah berikut untuk menjalankan aplikasi ini di lingkungan lokal Anda:

### 1. Persiapan Awal
Pastikan Anda sudah menginstal **PHP (v8.2 atau lebih tinggi)**, **Composer**, dan **MySQL/XAMPP** di komputer Anda.

### 2. Clone/Unduh Proyek
Ekstrak berkas proyek ini ke direktori web server Anda (misalnya di folder `htdocs` jika menggunakan XAMPP, atau folder pengerjaan pilihan Anda).

### 3. Instal Dependensi PHP
Buka Terminal/PowerShell pada direktori proyek, lalu jalankan perintah:
```bash
composer install
```

### 4. Salin Konfigurasi Environment
Salin file konfigurasi `.env.example` menjadi `.env` dengan perintah:
* **Windows (PowerShell):**
  ```powershell
  copy .env.example .env
  ```
* **Linux / macOS:**
  ```bash
  cp .env.example .env
  ```

### 5. Generate Application Key
Jalankan perintah ini untuk membuat kunci enkripsi aplikasi:
```bash
php artisan key:generate
```

### 6. Konfigurasi Basis Data
Buka berkas `.env` Anda dan sesuaikan konfigurasi database Anda. Contoh untuk MySQL:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=coba
DB_USERNAME=root
DB_PASSWORD=root
```
*(Pastikan Anda telah membuat database kosong bernama `coba` di phpMyAdmin Anda).*

### 7. Jalankan Migrasi dan Seeder (Mengisi Data Awal)
Jalankan perintah berikut untuk membuat tabel database dan mengisinya dengan data sampel (dummy data):
```bash
php artisan migrate --seed
```

### 8. Jalankan Server Lokal Laravel
Mulai server pengembangan Laravel dengan perintah:
```bash
php artisan serve
```

Aplikasi Anda sekarang aktif dan dapat diakses melalui browser Anda pada alamat:
👉 **[http://127.0.0.1:8000](http://127.0.0.1:8000)**

---
*Dibuat untuk memenuhi tugas Pemrograman Web - Jurusan Teknik Informatika PNP.*
