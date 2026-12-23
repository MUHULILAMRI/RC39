# Rental Car 39 (RC 39) — Official Website & CMS

Website resmi dan Content Management System (CMS) untuk **Rental Car 39 (RC 39)**, penyedia layanan rental mobil profesional yang melayani kebutuhan transportasi harian, perjalanan bisnis, hingga wisata dengan pilihan layanan **Rental Lepas Kunci** maupun **Rental dengan Sopir**.

Aplikasi ini dibangun menggunakan **Laravel 13**, **Blade Template Engine**, **Tailwind CSS v4**, **Alpine.js**, dan **Lucide Icons**, dengan konsep desain **Modern Minimalist + Soft Glassmorphism** yang mendukung **Light Mode** dan **Dark Mode**.

---

## Fitur Utama

### 1. Website Publik
- **Beranda (`/`)**: Menampilkan Hero Section, Armada Unggulan (*Featured Vehicles*), Layanan (*Rental Lepas Kunci* & *Rental dengan Sopir*), Keunggulan (*Why Choose Us*), Galeri Foto, Testimoni Pelanggan, FAQ Accordion, dan Call-to-Action.
- **Daftar Armada (`/armada`)**: Katalog seluruh kendaraan yang dilengkapi fitur pencarian (`q`) dan filter kategori (`City Car`, `MPV`, `SUV`, `Family Car`, `Premium`).
- **Detail Kendaraan (`/armada/{slug}`)**: Menampilkan galeri foto kendaraan, deskripsi lengkap, spesifikasi (tahun, kapasitas penumpang, transmisi, bahan bakar, bagasi), fitur unggulan, pilihan layanan, rekomendasi kendaraan terkait, serta tombol **Informasi Kendaraan via WhatsApp** dengan pesan otomatis.
- **Tentang Kami (`/tentang-kami`)**: Profil perusahaan, cerita singkat, visi & misi, serta nilai-nilai brand RC 39.
- **Kontak (`/kontak`)**: Informasi kontak lengkap (WhatsApp, telepon, email, alamat, jam operasional, media sosial) beserta integrasi Google Maps.

### 2. Admin CMS (`/admin`)
- **Autentikasi Admin (`/admin/login`)**: Sistem login berbasis session Laravel (`auth` middleware).
- **Dashboard (`/admin`)**: Ringkasan dan navigasi pengelolaan konten website.
- **Pengaturan Tampilan (`/admin/appearance`)**: Kustomisasi warna brand (`primary_color`, `primary_hover_color`, `accent_color`), pilihan Google Fonts untuk *display* dan *body* (`Outfit`, `Plus Jakarta Sans`, `Space Grotesk`, `Syne`, `Poppins`, `Manrope`, `Inter`, `DM Sans`), serta tema default (`light`, `dark`, `system`).
- **Manajemen Konten Halaman (`/admin/pages/{section}`)**: Pengelolaan konten dinamis untuk bagian `home`, `services`, `why-us`, `gallery`, `testimonials`, `faq`, `about`, dan `contact`.
- **Manajemen Armada (`/admin/vehicles`)**: CRUD data kendaraan lengkap termasuk pengaturan unggulan (*featured*), urutan tampil (`sort_order`), dan unggah gambar lokal.

### 3. Desain & Pengalaman Pengguna
- **Light Mode & Dark Mode**: Pengalih tema interaktif (*theme switcher*) dengan dukungan preferensi sistem.
- **Soft Glassmorphism**: Komponen kartu dan panel dengan efek kaca transparan (`glass-panel`, `glass-dark`).
- **Integrasi WhatsApp Langsung**: Pengunjung dapat langsung menghubungi admin melalui tautan `https://wa.me/...` dari halaman detail armada maupun tombol WhatsApp mengambang.
- **Fallback Konfigurasi**: Jika tabel database belum tersedia atau kosong, `SiteContent` dan `VehicleCatalog` otomatis mengambil data bawaan dari `config/rc39.php` dan `config/vehicles.php`.

---

## Teknologi yang Digunakan

| Komponen | Teknologi |
| :--- | :--- |
| **Backend** | PHP `^8.3`, Laravel Framework `^13.17` |
| **Frontend** | Blade, Tailwind CSS `^4.0`, Alpine.js `^3.17`, Lucide Icons |
| **Build Tool** | Vite `^8.0` (`laravel-vite-plugin`) |
| **Database** | SQLite (default) / kompatibel dengan MySQL & PostgreSQL |
| **Testing** | PHPUnit `^12.5` |

---

## Struktur Proyek

```text
app/
├── Http/Controllers/
│   ├── Admin/
│   │   ├── AppearanceController.php    # Pengaturan warna, font, dan tema default
│   │   ├── AuthController.php          # Login & logout admin CMS
│   │   ├── DashboardController.php     # Halaman utama admin
│   │   ├── PageContentController.php   # Editor konten halaman publik
│   │   └── VehicleAdminController.php  # CRUD armada kendaraan
│   ├── AboutController.php             # Halaman Tentang Kami
│   ├── ContactController.php           # Halaman Kontak
│   ├── HomeController.php              # Halaman Beranda
│   └── VehicleController.php           # Halaman Daftar & Detail Armada
├── Models/
│   ├── SiteSetting.php                 # Model penyimpanan pengaturan & konten CMS
│   ├── User.php                        # Model akun admin
│   └── Vehicle.php                     # Model data armada kendaraan
└── Support/
    ├── SiteContent.php                 # Helper cache & fallback konten situs
    └── VehicleCatalog.php              # Helper query, filter, & fallback katalog armada

config/
├── rc39.php                            # Data bawaan brand, kontak, layanan, FAQ, dll.
└── vehicles.php                        # Data bawaan daftar armada kendaraan

database/
├── migrations/
│   └── 2026_12_20_000001_create_cms_tables.php
└── seeders/
    └── DatabaseSeeder.php              # Seeder akun admin, pengaturan situs, & armada awal

resources/
├── css/app.css                         # Konfigurasi Tailwind v4 & style glassmorphism
├── js/app.js                           # Inisialisasi Alpine.js & Lucide Icons
└── views/
    ├── admin/                          # Tampilan dashboard & form Admin CMS
    ├── components/                     # Komponen reusable (navbar, footer, vehicle-card, dll.)
    ├── layouts/                        # Layout utama publik
    ├── pages/                          # Halaman publik (home, fleet, vehicle-detail, about, contact)
    └── sections/                       # Bagian-bagian halaman beranda

routes/
└── web.php                             # Definisi rute publik dan rute Admin CMS

tests/
└── Feature/
    ├── CmsTest.php                     # Pengujian autentikasi, appearance, & CRUD CMS
    └── Rc39PagesTest.php               # Pengujian render & filter halaman publik
```

---

## Instalasi & Menjalankan Secara Lokal

### Prasyarat
- **PHP** >= 8.3
- **Composer**
- **Node.js** & **npm**

### 1. Setup Otomatis (Rekomendasi)
Anda dapat menjalankan script setup bawaan dari `composer.json`:

```bash
composer setup
```

### 2. Setup Manual
Jika ingin melakukan instalasi langkah demi langkah:

```bash
# 1. Install dependency PHP
composer install

# 2. Salin file environment
cp .env.example .env

# 3. Generate application key
php artisan key:generate

# 4. Jalankan migrasi dan seeder database
php artisan migrate --seed

# 5. Install dependency frontend & build asset
npm install
npm run build
```

### 3. Menjalankan Server Pengembangan
Jalankan perintah berikut untuk mode pengembangan:

```bash
composer dev
```

Atau jalankan secara terpisah:

```bash
php artisan serve
npm run dev
```

Aplikasi dapat diakses melalui `http://127.0.0.1:8000`.

---

## Akses Admin CMS

Setelah menjalankan `php artisan db:seed` (atau `php artisan migrate --seed`), Anda dapat masuk ke halaman admin melalui `/admin/login` menggunakan kredensial default yang didefinisikan pada `database/seeders/DatabaseSeeder.php`:

- **URL Login:** `/admin/login`
- **Email:** `admin@rentalcar39.com`
- **Password:** `rc39admin123`

> **Catatan Keamanan:** Segera ubah email dan password default tersebut sebelum aplikasi digunakan pada lingkungan produksi.

---

## Pengujian (Testing)

Untuk menjalankan seluruh *test suite* (termasuk pengujian halaman publik dan fitur CMS):

```bash
php artisan test
```

Atau menggunakan script Composer:

```bash
composer test
```

---

## Lisensi

Proyek ini menggunakan lisensi [MIT](https://opensource.org/licenses/MIT).
