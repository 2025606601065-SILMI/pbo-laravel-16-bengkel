# Silmy Garage — Sistem Manajemen Bengkel Motor & Mobil

Aplikasi web berbasis Laravel untuk mengelola operasional harian bengkel motor dan mobil: pendataan stok sparepart dan jasa servis, data pelanggan beserta kendaraan, pembuatan nota servis (work order) dengan pemotongan stok otomatis, kalkulasi rekomendasi servis berikutnya berdasarkan odometer KM, pencetakan struk thermal 58mm, pengiriman nota melalui WhatsApp, serta laporan omzet dan estimasi laba.

---

## Identitas Mahasiswa

- **Nama:** [Isi Nama Lengkap Anda]
- **NPM:** [Isi NPM Anda]
- **Kelas:** [Isi Kelas Praktikum PBO Anda]
- **Tema Project:** Sistem Informasi Bengkel Motor & Mobil

---

## Teknologi yang Digunakan

- **Bahasa Pemrograman:** PHP 8.2+
- **Framework Backend:** Laravel 12
- **Frontend:** Blade Template, Tailwind CSS, Alpine.js, Vite
- **Database:** MySQL / SQLite (Eloquent ORM)
- **Testing:** PHPUnit

---

## Daftar Fitur Aplikasi

1. **Autentikasi & Hak Akses 2 Role (`owner`/`admin` vs `mekanik`/`kasir`):**
   - Pendaftaran akun pemilik pertama otomatis tertutup setelah akun pertama dibuat.
   - Pembatasan akses menggunakan middleware `CheckRole`: hanya `owner` dan `admin` yang dapat menghapus data master, melihat harga modal, serta mengakses laporan omzet & laba.
2. **Dashboard Statistik Real-Time:**
   - Menampilkan jumlah servis aktif (`antre` & `proses`), omzet lunas hari ini, jumlah master sparepart/jasa, jumlah kendaraan terdaftar, serta peringatan stok menipis.
3. **Operasi CRUD 4 Entitas Utama:**
   - **Items (`items`):** Master sparepart dan jasa servis dengan validasi harga & stok.
   - **Customers (`customers`):** Data pelanggan dan nomor WhatsApp.
   - **Vehicles (`vehicles`):** Data kendaraan kategori **Motor** dan **Mobil** beserta nomor polisi.
   - **Work Orders (`work_orders` & `work_order_details`):** Transaksi nota servis, progres pengerjaan (`antre` → `proses` → `selesai`), dan status pembayaran.
4. **Pencarian & Filter Multi-Modul:**
   - Pencarian sparepart/jasa berdasarkan nama/kode + filter kategori.
   - Pencarian pelanggan berdasarkan nama, nomor HP, atau nomor plat kendaraan.
   - Pencarian nota servis berdasarkan nomor invoice, plat nomor, atau nama pelanggan + filter status.
5. **Laporan Omzet & Estimasi Laba (`/reports`):**
   - Rekap omzet lunas, estimasi laba bersih (harga jual dikurangi modal), piutang belum lunas, dan 5 sparepart/jasa terlaris berdasarkan rentang tanggal.
6. **Fitur Unik Bengkel Motor & Mobil:**
   - **Rekomendasi Servis Berikutnya Otomatis:** Menghitung target KM servis berikutnya secara polimorfik (`+2.000 KM` untuk **Motor**, `+5.000 KM` untuk **Mobil**).
   - **Struk Thermal 58mm & Kirim Nota ke WhatsApp (`wa.me`):** Format nota otomatis untuk printer kasir thermal 58mm dan pesan WhatsApp pelanggan.

---

## Pemetaan Implementasi 14 Materi PBO

| Materi | Konsep PBO | Implementasi Class & Letak File | Keterangan Implementasi |
| :---: | :--- | :--- | :--- |
| **1–2** | **Class & Object** | `app/Domain/Billing/*`, `app/Domain/Vehicle/*`, `app/Domain/Receipt/*`, `app/Services/*`, `app/Support/*` | Lebih dari 10 *custom class* domain & layanan bisnis yang diinstansiasi saat transaksi servis, struk, dan laporan diproses. |
| **3** | **Property & Method** | `AbstractChargeItem`, `SparepartCharge`, `ServiceLaborCharge`, `AbstractServiceSchedule` | Atribut item/odometer beserta method kalkulasi subtotal, laba, validasi stok, dan target KM servis berikutnya. |
| **4** | **Constructor** | `AbstractChargeItem::__construct()`, `SparepartCharge::__construct()`, `WorkOrderService::__construct()` | Inisialisasi state objek item tagihan, jadwal servis kendaraan, dan *dependency injection* service layer. |
| **5** | **Encapsulation** | `app/Domain/Billing/AbstractChargeItem.php`, `app/Domain/Vehicle/AbstractServiceSchedule.php` | Properti `private` & `protected` (`$unitPrice`, `$quantity`, `$currentOdometer`) dengan validasi ketat pada *setter* dan *getter*. |
| **6** | **Inheritance (`extends`)** | `SparepartCharge` & `ServiceLaborCharge` extends `AbstractChargeItem`; `MotorcycleServiceSchedule` & `CarServiceSchedule` extends `AbstractServiceSchedule` | Pewarisan perilaku dasar tagihan nota dan jadwal perawatan berkala kendaraan. |
| **7** | **Polymorphism (Overriding)** | `SparepartCharge` vs `ServiceLaborCharge`; `MotorcycleServiceSchedule` vs `CarServiceSchedule`; `ThermalReceiptFormatter` vs `WhatsAppReceiptFormatter` | Perilaku berbeda pada `requiresStockDeduction()`, `calculateProfit()`, `getIntervalKm()`, dan `format()`. |
| **8** | **Abstraction** | `app/Domain/Billing/AbstractChargeItem.php`, `app/Domain/Vehicle/AbstractServiceSchedule.php` | *Abstract class* dengan *abstract method* yang wajib diimplementasikan oleh kelas turunannya. |
| **9** | **Interface (`implements`)** | `app/Interfaces/ReceiptFormatterInterface.php` | Kontrak `format(WorkOrder $workOrder): string` untuk berbagai kanal cetak/kirim struk. |
| **10** | **Static, Final, & Trait** | Trait: `app/Traits/FormatsIndonesianCurrency.php`<br>Final & Static: `app/Support/InvoiceNumberGenerator.php` | Trait pemformatan mata uang Rupiah dipakai ulang di domain & service; `final class InvoiceNumberGenerator::generate()` membuat nomor nota unik. |
| **11** | **Exception Handling** | `app/Exceptions/InsufficientStockException.php`, `app/Exceptions/InvalidWorkOrderStateException.php` | Dilempar oleh domain/service saat stok kurang atau status nota selesai diubah, lalu ditangkap blok `try-catch` di `WorkOrderController`. |
| **12** | **Relasi Objek & Database** | `app/Models/Vehicle.php` (`toServiceSchedule()`), `app/Services/WorkOrderService.php` (`mapItemToChargeObject()`) | Integrasi objek domain PBO dengan relasi model Eloquent (`Customer`, `Vehicle`, `Item`, `WorkOrder`, `WorkOrderDetail`). |
| **13** | **MVC & Service Layer** | `app/Services/WorkOrderService.php`, `app/Services/WorkshopReportService.php` | Pemisahan bersih logika bisnis PBO dari HTTP Controller, Routing, Model, dan Blade View. |
| **14** | **Testing & Publikasi** | `tests/Unit/PboDomainTest.php`, `tests/Feature/WorkshopFlowTest.php` | Pengujian otomatis unit PBO dan alur fitur lengkap serta riwayat commit Git bertahap. |

---

## Panduan Instalasi & Konfigurasi Database

1. **Clone repository:**
   ```bash
   git clone https://github.com/username/pbo-laravel-xx-bengkel.git
   cd pbo-laravel-xx-bengkel
   ```
2. **Install dependensi PHP & Frontend:**
   ```bash
   composer install
   npm install
   ```
3. **Salin file konfigurasi lingkungan & generate key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. **Konfigurasi database di file `.env`:**
   - **Opsi A (MySQL - XAMPP):**
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=web_bengkel
     DB_USERNAME=root
     DB_PASSWORD=
     ```
   - **Opsi B (SQLite):**
     ```env
     DB_CONNECTION=sqlite
     ```
5. **Jalankan migrasi database, seeder data contoh, dan build aset:**
   ```bash
   php artisan migrate --seed
   npm run build
   ```
6. **Jalankan server lokal:**
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000` di browser.

### Akun Demo (Hasil Seeder)
- **Admin:** `admin@bengkel.test` | Password: `password`
- **Mekanik:** `mekanik@bengkel.test` | Password: `password`

---

## Screenshot Tampilan Aplikasi

### 1. Halaman Login (Owner & Mekanik)
![Halaman Login](screenshots/1-login.png)

### 2. Dashboard Statistik Silmy Garage
![Dashboard](screenshots/2-dashboard.png)

### 3. Transaksi & Nota Servis
![Transaksi Servis](screenshots/3-servis.png)

### 4. Laporan Omzet & Laba Bersih
![Laporan Omzet](screenshots/4-laporan.png)
## Tautan Video Demonstrasi

- **YouTube:** [Tempelkan Link Video Demo YouTube Anda di Sini]
