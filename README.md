# Laravel Online Sales

Aplikasi praktikum penjualan online (Admin dan Pelanggan) berbasis Laravel 13.

## Kebutuhan
- PHP 8.3 atau lebih baru, Composer, MySQL/MariaDB, Git

## Instalasi
git clone (url-repository) laravel-online-sales
cd laravel-online-sales
composer install
copy .env.example .env        (di Linux/macOS: cp .env.example .env)
php artisan key:generate
(buat database laravel_online_sales lalu atur DB_* pada .env)
php artisan migrate --seed
php artisan storage:link
php artisan serve

Pastikan file public/css/store.css tersedia.

## Akun latihan
- Admin: admin@example.com / Admin12345!
- Pelanggan: daftar melalui /register

## Pengujian
Ikuti checklist M8.4 pada modul praktikum.

## Production Deployment
- **Production Web URL:** https://laravel-online-sales-navy.vercel.app
- **Production API Base URL:** https://laravel-online-sales-navy.vercel.app/api/v1

## Dokumentasi API Endpoint Baru

### Get Admin Order Statistics
Mengambil ringkasan statistik pesanan (total pesanan, total pendapatan, dan rincian jumlah pesanan berdasarkan status) khusus untuk pengguna dengan peran *admin*.

- **Method:** `GET`
- **URL:** `https://laravel-online-sales-navy.vercel.app/api/v1/admin/orders/stats`
- **Authorization:** Wajib menyertakan token Sanctum milik akun dengan *role* `admin` pada header:
  - `X-Authorization: Bearer <access_token>` *(atau `Authorization: Bearer <access_token>`)*
  - `Accept: application/json`
- **Request Body:** Tidak ada (*None*)

#### Response Sukses (`200 OK`)
```json
{
    "message": "Statistik order berhasil diambil.",
    "data": {
        "total_orders": 0,
        "total_revenue": 0,
        "orders_by_status": {
            "pending": 0,
            "confirmed": 0,
            "processed": 0,
            "shipped": 0,
            "completed": 0,
            "cancelled": 0
        }
    }
}

```

#### Response Error (`401 Unauthenticated`)
```json
{
    "message": "Unauthenticated."
}
```

#### Response Error (`403 Forbidden`)
```json
{
    "message": "Anda tidak memiliki hak akses untuk halaman ini."
}
```