# SPK Bansos Desa - Sistem Pendukung Keputusan Penerima Bantuan

SPK Bansos Desa adalah aplikasi web yang dirancang untuk membantu aparat desa dalam menentukan prioritas penerima bantuan sosial (bansos) secara objektif. Aplikasi ini mengimplementasikan metode **Fuzzy Simple Additive Weighting (Fuzzy SAW)** untuk melakukan perankingan calon penerima berdasarkan kriteria-kriteria yang telah ditetapkan.

## Fitur Utama

- **Manajemen Multi-Peran**: Sistem memiliki dua peran utama:
  - **Admin**: Mengelola semua data master (RT, Pengguna, Penduduk, Kriteria), menjalankan perhitungan akhir, dan mengekspor laporan.
  - **Perangkat Desa**: Melakukan input data penilaian untuk penduduk di wilayah RT yang menjadi tanggung jawabnya.
- **Perhitungan Fuzzy SAW**: Logika perhitungan yang transparan, memungkinkan Admin untuk melihat setiap tahapan kalkulasi:
  - Data Mentah
  - Matriks Fuzzifikasi (X)
  - Matriks Normalisasi (R)
  - Peringkat Akhir (V)
- **Manajemen Kriteria Dinamis**: Admin dapat mendefinisikan kriteria dengan dua tipe fuzzifikasi:
  - **Fungsi Linear (Naik/Turun)**: Untuk data numerik seperti penghasilan atau jumlah tanggungan.
  - **Skor Bobot Langsung**: Untuk data kualitatif/kategorikal seperti jenis pekerjaan atau kondisi rumah.
- **Notifikasi**: Admin menerima notifikasi setiap kali Perangkat Desa menyelesaikan input data penilaian.
- **Ekspor Laporan**: Hasil perankingan akhir dapat diekspor ke format **Excel** dan **PDF** untuk keperluan pelaporan dan dokumentasi.
- **Keamanan Terstruktur**: Otorisasi berbasis data memastikan Perangkat Desa hanya dapat mengakses data penduduk di RT yang ditugaskan kepadanya.

## Teknologi yang Digunakan

- **Backend**: Laravel 9
- **Frontend**: Tailwind CSS
- **Database**: MySQL
- **Dependensi Utama**:
  - `laravel/ui`: Untuk scaffolding autentikasi.
  - `maatwebsite/excel`: Untuk fungsionalitas ekspor ke Excel.
  - `barryvdh/laravel-dompdf`: Untuk fungsionalitas ekspor ke PDF.

## Panduan Instalasi

Berikut adalah langkah-langkah untuk menginstal dan menjalankan proyek ini di lingkungan lokal.

### Prasyarat

- PHP >= 8.0
- Composer
- Node.js & NPM
- Database Server (contoh: MySQL, MariaDB)
- Web Server (contoh: Nginx, Apache, atau `php artisan serve`)

### Langkah-langkah Instalasi

1.  **Clone Repositori**
    Buka terminal Anda dan clone repositori ini ke direktori lokal Anda.

    ```bash
    git clone https://github.com/RahmatDeny/Laravel-Sistem-Pendukung-Keputusan-Penerima-Bantuan.git
    cd spk-bansos-desa
    ```

2.  **Instal Dependensi PHP**
    Instal semua package PHP yang dibutuhkan menggunakan Composer.

    ```bash
    composer install
    ```

3.  **Instal Dependensi JavaScript**
    Instal semua package Node.js yang dibutuhkan menggunakan NPM.

    ```bash
    npm install
    ```

4.  **Konfigurasi Lingkungan (.env)**
    Salin file `.env.example` menjadi `.env`.

    ```bash
    cp .env.example .env
    ```
    Buka file `.env` dan konfigurasikan koneksi database Anda:
    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=spk_bansos_desa
    DB_USERNAME=root
    DB_PASSWORD=
    ```
    *Pastikan Anda sudah membuat database `spk_bansos_desa` di server database Anda.*

5.  **Generate Kunci Aplikasi**
    Buat kunci enkripsi unik untuk aplikasi Anda.

    ```bash
    php artisan key:generate
    ```

6.  **Migrasi dan Seeding Database**
    Jalankan migrasi untuk membuat semua tabel database, lalu jalankan seeder untuk mengisi database dengan data awal (termasuk data pengguna dan data studi kasus).

    ```bash
    php artisan migrate --seed
    ```
    Perintah ini akan membuat semua tabel dan mengisinya dengan:
    - Akun Admin: `admin@gmail.com` (password: `1`)
    - Akun Perangkat Desa: `perangkat@gmail.com` (password: `1`)
    - Data RT, Penduduk, Kriteria, dan Penilaian.

7.  **Compile Aset Frontend**
    Compile file CSS dan JavaScript menggunakan Laravel Mix.

    ```bash
    npm run dev
    ```

8.  **Jalankan Server Pengembangan**
    Anda sekarang siap untuk menjalankan aplikasi.

    ```bash
    php artisan serve
    ```
    Aplikasi akan berjalan dan dapat diakses di `http://127.0.0.1:8000`.

## Akun Demo

Setelah menjalankan `db:seed`, Anda dapat login menggunakan akun berikut:

-   **Role Admin**
    -   **Email**: `admin@gmail.com`
    -   **Password**: `1`

-   **Role Perangkat Desa**
    -   **Email**: `perangkat@gmail.com`
    -   **Password**: `1`

---

Selamat, aplikasi SPK Bansos Desa Anda siap digunakan!