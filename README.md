# LaOdeStore

Aplikasi e-commerce full-stack berbasis **Laravel 13**, **Livewire 4**, dan **Filament 5**, lengkap dengan pengujian otomatis menggunakan **Pest** serta alur keranjang belanja berbasis _cookie_ yang tervalidasi.

## Ringkasan Proyek

**LaOdeStore** dirancang untuk menyajikan katalog produk yang responsif, penyaringan multi-atribut dengan sinkronisasi URL, manajemen keranjang yang aman dari _edge case_ kuantitas/stok, serta panel administrasi untuk pengelolaan katalog dan pesanan.

### Fitur Utama

- **Katalog & Filtering Real-Time (`ProductsPage`)**
    - Filter berdasarkan kategori, _brand_, status (_featured_, _on sale_), serta rentang harga Rupiah (`min_price` & `max_price` dengan _debounce_).
    - Pengurutan produk (`latest`, harga terendah–tertinggi, dan tertinggi–tertingah) serta sinkronisasi parameter _query_ (`#[Url]`) dan paginasi.
- **Manajemen Keranjang Tervalidasi (`CartManagement` & `CartPage`)**
    - Operasi `addItemToCart`, `addItemToCartWithQty`, `incrementQuantity`, `decrementQuantity`, dan `removeCartItem`.
    - Validasi status aktif (`is_active`), ketersediaan stok (`in_stock` serta batas kolom stok bila tersedia), dan normalisasi _payload_ JSON _cookie_ (`cart_items`).
    - Penanganan _state_ ramah _testing_ melalui dukungan _array_ item yang sudah ada (`$existingItems`) tanpa memaksa manipulasi internal `CookieJar`.
- **Sinkronisasi Badge Header (`Navbar`)**
    - Pembaruan jumlah item keranjang secara reaktif melalui _event_ Livewire (`update-cart-count` / `cart-updated`).
- **Panel Admin (`Filament 5`)**
    - Manajemen data master _brand_, kategori, produk, dan operasional toko.
- **Automated Testing (`Pest`)**
    - Pengujian fitur untuk alur keranjang, halaman produk, dan integritas respons aplikasi (menggunakan SQLite in-memory + `RefreshDatabase` pada skenario yang membutuhkan migrasi).

## Tech Stack

| Layer             | Teknologi                                                 |
| :---------------- | :-------------------------------------------------------- |
| Backend Framework | Laravel 13 (PHP 8.x)                                      |
| Reactive UI       | Livewire 4 + Blade + Tailwind CSS                         |
| Admin Panel       | Filament 5                                                |
| Testing           | Pest                                                      |
| Database          | MySQL / MariaDB (produksi), SQLite `:memory:` (pengujian) |

## Struktur Penting

```text
app/
├── Helpers/CartManagement.php        # Logika cart, validasi stok/status, & helper cookie
├── Livewire/
│   ├── CartPage.php                  # Halaman keranjang & aksi +, -, remove
│   ├── ProductsPage.php                # Katalog, filter URL, sorting, & addToCart
│   └── Partials/Navbar.php           # Navigasi & badge jumlah item keranjang
resources/views/livewire/
├── cart-page.blade.php
├── products-page.blade.php
└── partials/navbar.blade.php
tests/Feature/
├── CartManagementTest.php
└── ProductsPageTest.php
```
Markdown
## Instalasi Lokal

1. **Clone repositori**

   ```bash
   git clone [https://github.com/laode01/mystoreabc.git](https://github.com/laode01/mystoreabc.git)
   cd mystoreabc
Install dependensi PHP & Node

Bash
composer install
npm ci
Siapkan environment

Bash
cp .env.example .env
php artisan key:generate
Sesuaikan konfigurasi database (DB_*) dan storage pada berkas .env.

Migrasi & storage link

Bash
php artisan migrate
php artisan storage:link
Build aset frontend & jalankan aplikasi

Bash
npm run build
php artisan serve
Menjalankan Test
Jalankan seluruh pengujian Pest:

Bash
php artisan test
Untuk menjalankan pengujian modul tertentu:

Bash
php artisan test --filter=Cart
php artisan test --filter=Products
Lisensi
Proyek ini dibuat untuk keperluan portofolio dan pembelajaran. Jika ingin membuka penggunaan ulang secara publik, tambahkan berkas LICENSE berlisensi MIT di root repositori.


Klik **Commit changes...** di GitHub.

### Sinkronkan Lokal Agar Tidak Beda Riwayat

Setelah commit langsung di GitHub, tarik perubahannya ke PowerShell lokal:

```powershell
cd C:\xampp\htdocs\mystoreabc
git pull --rebase origin main
