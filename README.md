# GudangBis 🚌📦

**GudangBis** adalah sistem manajemen inventaris modern yang dirancang khusus untuk bengkel armada bus. Aplikasi ini membantu mengelola stok suku cadang, memantau kondisi stok kritis, serta mencatat penggunaan barang pada setiap unit bus secara real-time.

![Preview Dashboard](file:///C:/Users/admin/.gemini/antigravity/brain/e540ff05-6047-49c0-ae84-aab03fbf1911/gudangbis_mockup_1776819243672.png)

## ✨ Fitur Utama

-   **🚀 Dashboard Utama**: Ringkasan statistik total suku cadang, armada bus, dan transaksi hari ini.
-   **⚠️ Peringatan Stok**: Sistem otomatis mendeteksi suku cadang yang di bawah batas minimum (Status Aman, Rendah, Kritis).
-   **🛠️ Manajemen Suku Cadang**: Kelola SKU, kategori, stok, dan satuan barang dengan mudah.
-   **🚍 Manajemen Armada Bus**: Pendataan unit bus beserta nomor plat dan tipe armada.
-   **📝 Riwayat Transaksi**: Pencatatan mutasi barang keluar yang terhubung langsung ke unit bus penerima.
-   **🎨 UI/UX Premium**: Antarmuka modern yang responsif dengan Tailwind CSS, Lucide Icons, dan font Plus Jakarta Sans.

## 🛠️ Tech Stack

-   **Backend**: Laravel 11/12
-   **Frontend**: Tailwind CSS, Blade Templating, Lucide Icons
-   **Database**: MySQL / MariaDB
-   **Icons**: Lucide Icons

## 🚀 Cara Instalasi

1.  **Clone Repository**
    ```bash
    git clone https://github.com/username/bengkel-bis-app.git
    cd bengkel-bis-app
    ```

2.  **Instal Dependensi**
    ```bash
    composer install
    npm install && npm run dev
    ```

3.  **Konfigurasi Environment**
    Salin file `.env.example` menjadi `.env` dan sesuaikan pengaturan database Anda.
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4.  **Migrasi Database**
    Buat database baru bernama `gudang_bis` lalu jalankan migrasi:
    ```bash
    php artisan migrate
    ```

5.  **Jalankan Aplikasi**
    ```bash
    php artisan serve
    ```
    Buka `http://localhost:8000` di browser Anda.

## 📸 Screenshots

| Daftar Suku Cadang | Daftar Armada Bus |
|-------------------|-------------------|
| ![Parts](https://via.placeholder.com/400x250?text=Parts+List) | ![Buses](https://via.placeholder.com/400x250?text=Bus+Fleet) |

---

Dibuat dengan ❤️ untuk efisiensi manajemen armada bus.
