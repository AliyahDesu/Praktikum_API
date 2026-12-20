# REST API Katalog Kue (Laravel Sanctum)

Proyek ini adalah implementasi REST API menggunakan Laravel dan autentikasi Laravel Sanctum untuk studi kasus **Katalog Kue**.

**Identitas Mahasiswa:**
- **Nama:** Fiijannatin Aliyah
- **NPM:** 011240005
- **Studi Kasus:** Katalog Kue (`name`, `flavor`, `price`)

---

## 🛠️ Cara Instalasi & Menjalankan Proyek

1. **Clone repository ini:**
   ```bash
   git clone https://github.com
   cd Praktikum_API
   ```
2. **Install dependencies:**
   ```bash
   composer install
   ```
3. **Konfigurasi Environment:**
   Salin file `.env.example` menjadi `.env`, lalu sesuaikan konfigurasi database (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. **Jalankan Migrasi & Seeder (Minimal 5 data kue):**
   ```bash
   php artisan migrate --seed
   ```
5. **Jalankan Server Lokal:**
   ```bash
   php artisan serve
   ```

---

## 📌 Daftar Endpoint API

### A. Autentikasi (Sanctum)

| Method | Endpoint | Hak Akses | Deskripsi | Body / Header |
| :--- | :--- | :--- | :--- | :--- |
| `POST` | `/api/register` | Public | Registrasi akun user baru | JSON: `name`, `email`, `password`, `password_confirmation` |
| `POST` | `/api/login` | Public | Login & mendapatkan Bearer Token | JSON: `email`, `password` |
| `GET` | `/api/profile` | Protected | Melihat profil user yang sedang login | Header: `Authorization: Bearer {token}` |
| `POST` | `/api/logout` | Protected | Logout & menghapus akses token aktif | Header: `Authorization: Bearer {token}` |

### B. Resource Katalog Kue (`/api/cakes`)

| Method | Endpoint | Hak Akses | Deskripsi | Body / Header |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/api/cakes` | Public | Menampilkan seluruh daftar kue | - |
| `GET` | `/api/cakes/{id}` | Public | Menampilkan detail satu kue berdasarkan ID | - |
| `POST` | `/api/cakes` | Protected | Menambahkan data kue baru | Header: `Bearer {token}` <br> JSON: `name`, `flavor`, `price` |
| `PUT` | `/api/cakes/{id}` | Protected | Memperbarui seluruh data kue | Header: `Bearer {token}` <br> JSON: `name`, `flavor`, `price` |
| `PATCH` | `/api/cakes/{id}` | Protected | Memperbarui sebagian data kue | Header: `Bearer {token}` <br> JSON: `name` / `flavor` / `price` |
| `DELETE` | `/api/cakes/{id}` | Protected | Menghapus data kue berdasarkan ID | Header: `Bearer {token}` |

---

## ✅ Hasil Pengujian Wajib (18 Skenario)

Dokumentasi bukti screenshot seluruh pengujian tersedia di folder `screenshots/` dan file koleksi tersedia pada file `.postman_collection.json` di repository ini.

| No. | Skenario Pengujian | Endpoint | Expected Status | Hasil |
| :---: | :--- | :--- | :---: | :---: |
| 1 | Registrasi berhasil | `POST /api/register` | `201` | ✅ Sesuai |
| 2 | Registrasi email duplikat | `POST /api/register` | `422` | ✅ Sesuai |
| 3 | Login berhasil | `POST /api/login` | `200` | ✅ Sesuai |
| 4 | Login dengan password salah | `POST /api/login` | `401` | ✅ Sesuai |
| 5 | Menampilkan seluruh data | `GET /api/cakes` | `200` | ✅ Sesuai |
| 6 | Menampilkan detail data | `GET /api/cakes/{id}` | `200` | ✅ Sesuai |
| 7 | Menambahkan data tanpa token | `POST /api/cakes` | `401` | ✅ Sesuai |
| 8 | Menambahkan data dengan token | `POST /api/cakes` | `201` | ✅ Sesuai |
| 9 | Menambahkan data tidak valid dengan token | `POST /api/cakes` | `422` | ✅ Sesuai |
| 10 | Memperbarui seluruh data dengan token | `PUT /api/cakes/{id}` | `200` | ✅ Sesuai |
| 11 | Memperbarui sebagian data dengan token | `PATCH /api/cakes/{id}` | `200` | ✅ Sesuai |
| 12 | Mengakses ID yang tidak tersedia | `GET /api/cakes/999` | `404` | ✅ Sesuai |
| 13 | Menghapus data dengan token | `DELETE /api/cakes/{id}` | `204` | ✅ Sesuai |
| 14 | Mengakses data yang telah dihapus | `GET /api/cakes/{id}` | `404` | ✅ Sesuai |
| 15 | Mengakses profile dengan token valid | `GET /api/profile` | `200` | ✅ Sesuai |
| 16 | Mengakses profile dengan token palsu | `GET /api/profile` | `401` | ✅ Sesuai |
| 17 | Logout | `POST /api/logout` | `200` | ✅ Sesuai |
| 18 | Mengakses profile menggunakan token setelah logout | `GET /api/profile` | `401` | ✅ Sesuai |
