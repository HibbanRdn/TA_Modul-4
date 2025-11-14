# 📇 Sistem Manajemen Kontak – Tugas Akhir Praktikum Pemrograman Web

Repositori ini berisi implementasi **Sistem Manajemen Kontak Sederhana** sebagai tugas akhir mata kuliah **Praktikum Pemrograman Web**.
Aplikasi menyediakan fitur untuk **menambah**, **mengedit**, **menghapus**, dan **menampilkan** daftar kontak, serta mekanisme **session management** untuk autentikasi.

---

## 📁 Struktur Folder

```bash
TA_SistemKontak/
├── login.php
├── index.php
├── assets/
│   └── logo/
│       └── logo.png
└── README.md
```

---

## 🧠 Deskripsi Singkat – Tugas Akhir

**Judul Proyek:** Sistem Manajemen Kontak
**Tujuan:**
Membangun aplikasi web sederhana berbasis **PHP Native**, **TailwindCSS** untuk mengelola informasi kontak dengan mekanisme session login.

### 🎯 Mahasiswa diharapkan mampu:
* Membuat **form tambah kontak** dengan validasi input.
* Menampilkan **daftar kontak** dalam tabel yang responsif.
* Mengembangkan fitur **edit** & **hapus** data.
* Menerapkan **session management** untuk login/logout.
* Mengorganisir struktur proyek yang bersih dan terstruktur.

---

## 🧩 Teknologi yang Digunakan
* ⚙️ **PHP Native**
* 🎨 **Tailwind CSS**
* 📦 **JSON File Storage**
* 🧭 **JavaScript (validasi & interaksi)**
* 🐙 **Git & GitHub**

---

## 🚀 Output Proyek

Aplikasi web dengan fitur utama:

| 🧩 Fitur                       | 📝 Deskripsi                                 |
| ------------------------------ | -------------------------------------------- |
| **Login (Session Management)** | Autentikasi sederhana dengan session.        |
| **Tambah Kontak**              | Form dengan validasi (nama, email, telepon). |
| **Daftar Kontak**              | Tabel responsif menampilkan seluruh data.    |
| **Edit Kontak**                | Mengubah data kontak yang tersimpan.         |
| **Hapus Kontak**               | Menghapus kontak dari penyimpanan JSON.      |

### ✨ Fitur Utama Tambahan:
* Tampilan clean menggunakan Tailwind.
* Redirect otomatis jika belum login.
* Penyimpanan data tanpa database (menggunakan JSON).
* Validasi input pada form.

---

## ⚙️ Cara Menjalankan

### 1️⃣ Clone repositori:

```bash
git clone https://github.com/HibbanRdn/TA_Modul-4.git
```

### 2️⃣ Masuk ke folder proyek:

```bash
cd TA_Modul-4
```

### 3️⃣ Jalankan server PHP lokal:

```bash
php -S localhost:8000
```

### 4️⃣ Akses di browser:

```
http://localhost:8000
```

### 5️⃣ Login dengan akun default:

```
Username: admin
Password: admin123
```

---

## 🌍 Demo / Deploy

Jika Anda men-deploy (opsional), bagian ini bisa diisi:
👉 *Tambahkan URL demo di sini jika sudah tersedia*

---

## 📸 Preview Tampilan Aplikasi

### 🔐 Halaman Login

<p align="center"><img src="loginPage.png" alt="Login Page" width="600"></p>

### 📋 Dashboard

<p align="center"><img src="dashboard.png" alt="Dashboard Page" width="600"></p>

---

## 👨‍💻 Dibuat Oleh
* **Nama:** Muhamad Hibban Ramadhan
* **NPM:** 2315061094
* **Program Studi:** Teknik Informatika
* **Kelas:** PPW-E
* **Mata Kuliah:** Praktikum Pemrograman Web