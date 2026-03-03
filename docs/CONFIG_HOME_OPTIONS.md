# Konfigurasi Halaman Home (Options Table)

**Jika migration umum error "Table already exists" atau ingin anggap semua migration lama sudah jalan**, jalankan sekali:
```bash
php artisan migrate:mark-done-before-home-config
php artisan migrate:fix-migrations-table   # agar tabel migrations pakai id AUTO_INCREMENT
php artisan migrate
```

---

Semua nilai yang dulu hardcode di halaman home, layout, dan section contact sekarang diambil dari tabel **options** (bisa diedit via **Dashboard → Settings**).

## Key yang dipakai

| Key | Dipakai di | Deskripsi |
|-----|------------|-----------|
| `HeroImage` | Home – hero background | URL gambar background hero (full URL atau path) |
| `WhatsApp` | Home CTA, Layout (floating button) | Link WhatsApp (format: `https://wa.me/62xxxxxxxxxx`) |
| `AboutImage` | Home – section about | Path gambar about (contoh: `assets/images/h-about.jpg`) |
| `Address` | Contact section | Alamat lengkap (bisa HTML) |
| `PhoneNumber` | Contact section | Nomor telepon |
| `Email` | Contact section | Email kontak |
| `Website` | Contact section | URL situs/company (contoh: `https://life-coach.id`) |
| `Googlemap` | Contact section | URL embed Google Maps (iframe `src`) |

## Menambah / mengubah nilai

1. Jalankan migration (sekali):  
   `php artisan migrate --path=database/migrations/2025_03_03_100000_seed_home_config_options.php`  
   Migration akan mengisi key di atas dengan nilai default jika belum ada.  
   Jika muncul error terkait kolom `id` (environment lama), tambah key secara manual lewat Dashboard → Settings → Create.

2. Ubah nilai kapan saja lewat **Dashboard → Settings**:  
   - Cari key (mis. `WhatsApp`, `HeroImage`), edit value, simpan.  
   - Atau buat key baru lalu isi key dan value.

## Fallback

Di view dipakai `option('Key', 'default')`. Jika key belum ada di database, nilai `default` yang dipakai sehingga halaman tidak error.
