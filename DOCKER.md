# Menjalankan idSpeakers dengan Docker

## Persyaratan

- Docker & Docker Compose terpasang di mesin Anda.

## Pengaturan .env untuk Docker

Pastikan di `.env` Anda (atau gunakan variabel environment dari docker-compose):

- `DB_HOST=mysql` (bukan localhost)
- `REDIS_HOST=redis` (bukan 127.0.0.1)

Nilai ini sudah di-set di `docker-compose.yml` lewat `environment`, jadi tidak wajib mengubah file `.env` jika Anda hanya menjalankan lewat Docker.

## Perintah

### 1. Build dan jalankan semua service

```bash
docker compose build
docker compose up -d
```

Aplikasi akan berjalan di **http://localhost:8000**.

### 2. Install dependency & migrasi (pertama kali / setelah clone)

```bash
# Install Composer (jika vendor belum ada)
docker compose run --rm app composer install

# Generate key & migrasi
docker compose run --rm app php artisan key:generate
docker compose run --rm app php artisan migrate
```

### 3. Perintah Artisan lainnya

```bash
docker compose exec app php artisan <command>
# Contoh:
docker compose exec app php artisan cache:clear
docker compose exec app php artisan tinker
```

### 4. Stop

```bash
docker compose down
```

### 5. Stop dan hapus data MySQL

```bash
docker compose down -v
```

## Service

| Service | Port | Keterangan        |
|--------|------|-------------------|
| Nginx  | 8000 | Web server        |
| MySQL  | 3306 | Database          |
| Redis  | 6379 | Cache/session     |
| App    | -    | PHP-FPM (Laravel) |

## Troubleshooting

- **Permission storage**:  
  `docker compose exec app chown -R www-data:www-data storage bootstrap/cache`  
  lalu `chmod -R 775 storage bootstrap/cache` di host jika perlu.

- **DB connection error**: Pastikan container MySQL sudah running (`docker compose ps`) dan `DB_*` di `.env` sesuai (user/password sama dengan di `docker-compose.yml`).
