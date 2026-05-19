# Aplikasi Rekam Jejak & Advokasi Penyakit Akibat Kerja (PAK) Terpadu

Aplikasi platform terpadu untuk melakukan manajemen data pekerja, perekaman riwayat kesehatan okupasional, pemantauan riwayat pajanan & Alat Pelindung Diri (APD), serta pendampingan (advokasi) kasus Penyakit Akibat Kerja (PAK) dan keselamatan kerja (K3) di Indonesia.

Aplikasi ini menggunakan arsitektur modern yang memisahkan **Laravel sebagai API Backend** dan **Next.js (React) sebagai SPA Frontend**.

---

## 🚀 Fitur Utama Aplikasi

### 1. 🗺️ Peta Interaktif GIS (Sebaran Resiko Pajanan Asbes)
* Visualisasi pemetaan tingkat resiko pajanan asbes di 32 provinsi di Indonesia.
* Dilengkapi dengan panel informasi legenda GIS, peta kompas arah angin, skala peta grafis dinamis, serta navigasi interaktif.
* Level resiko provinsi dipetakan secara dinamis berdasarkan data GeoJSON terstandarisasi.

### 2. 📋 Sistem Registrasi & Stepper Terpadu
* Alur pendaftaran pekerja multi-langkah (3-step wizard) yang terintegrasi penuh.
* Formulir dinamis terstruktur untuk merekam:
  * **Profil Medis Baseline:** Riwayat penyakit, alergi, riwayat operasi, konsumsi obat-obatan (menggunakan toggle Ya/Tidak).
  * **Riwayat Pemeriksaan (MCU):** Tanggal, lokasi, nama dokter, dan status pendamping.
  * **Riwayat Mutasi & Pekerjaan:** Input terpisah untuk *Tahun Mulai* dan *Tahun Selesai* yang dikonversi otomatis ke format penyimpanan database.

### 3. ⚖️ Dashboard & Sistem Pelacakan Advokasi Kasus
* Pemantauan progres alur kasus advokasi (PAK, K3, PHK) secara real-time yang terbagi dalam **6 Fase Utama**:
  1. Pajanan (Riwayat Pajanan)
  2. Diagnosis (Persetujuan Dokter)
  3. Pelaporan (Perusahaan Lapor)
  4. Penetapan (Penetapan PAK)
  5. Kompensasi (BPJS Ketenagakerjaan)
  6. Rehabilitasi (BPJS Kesehatan)
* Tabel log yang responsif, rapi, dan memiliki fitur penataan pelipatan teks status otomatis (*auto-wrapping*) untuk mencegah tabrakan tampilan.

### 4. 📂 Rekam Jejak PAK & Riwayat Pemeriksaan Terstruktur
* Tabel grid terpadu yang menampilkan riwayat pajanan bahaya & kepatuhan APD lengkap dengan garis pembatas kontras tinggi (*high contrast grid vertical/horizontal lines*).
* Desain minimalis tanpa kotak foto profil placeholder untuk meningkatkan kebersihan visual.

---

## 🛠️ Stack Teknologi

### Backend (Root Directory)
* **Framework:** Laravel 10.x (PHP 8.x)
* **Database:** MySQL / MariaDB (Eloquent ORM)
* **Fitur Utama:** API Resource Controllers, Database Seeders, DomPDF Export.

### Frontend (`/frontend` Directory)
* **Framework:** Next.js 14 (App Router)
* **Bahasa:** TypeScript / JavaScript (ES6+)
* **Styling:** Tailwind CSS & Shadcn UI
* **Visualisasi Peta:** MapLibre GL / React Map GL
* **Ikonografi:** Lucide React

---

## ⚙️ Cara Menjalankan Aplikasi Secara Lokal

### 1. Prasyarat Sistem
Pastikan komputer Anda sudah terinstal:
* PHP (minimal versi 8.1)
* Composer
* Node.js (minimal versi 18)
* MySQL / MariaDB Server (misalnya menggunakan XAMPP atau Laragon)

### 2. Menjalankan Backend Laravel (Root)
1. Buka terminal pada root project (`data_pak-main`).
2. Duplikat file konfigurasi `.env`:
   ```bash
   cp .env.example .env
   ```
3. Sesuaikan koneksi database MySQL Anda pada file `.env` (misal nama database: `data_pak`).
4. Instal dependensi PHP:
   ```bash
   composer install
   ```
5. Buat Application Key:
   ```bash
   php artisan key:generate
   ```
6. Jalankan Migrasi database & Seeders:
   ```bash
   php artisan migrate:fresh --seed
   ```
   *(Tersedia juga Seeder khusus pengujian skala besar: `php artisan db:seed --class=RichWorkerSeeder`)*.
7. Jalankan server Laravel:
   ```bash
   php artisan serve
   ```
   *Backend secara default akan berjalan di `http://127.0.0.1:8000`.*

### 3. Menjalankan Frontend Next.js (`/frontend`)
1. Buka terminal baru dan masuk ke direktori frontend:
   ```bash
   cd frontend
   ```
2. Instal dependensi Node.js:
   ```bash
   npm install
   ```
3. Jalankan server pengembangan Next.js:
   ```bash
   npm run dev
   ```
   *Frontend secara default akan berjalan di `http://localhost:3000`.*

---

## 📁 Struktur Direktori Utama

* `/app` — Model, Controller, dan Services Laravel.
* `/database` — Migrasi database, Seeders, dan Factories.
* `/routes` — Defini API Backend (`api.php`).
* `/frontend` — Seluruh kode aplikasi Next.js:
  * `/src/app` — Halaman & Routing SPA (Dashboard, Advokasi, Pekerja, Pendaftaran).
  * `/src/components` — Komponen UI Reusable (Peta GIS, Stepper Wizard, Bagan Advokasi).
  * `/src/data` — Data JSON Statis & GeoJSON Peta Indonesia.
