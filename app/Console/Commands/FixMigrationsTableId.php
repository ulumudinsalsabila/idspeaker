<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FixMigrationsTableId extends Command
{
    protected $signature = 'migrate:fix-migrations-table';

    protected $description = 'Set kolom id di tabel migrations sebagai AUTO_INCREMENT (untuk environment yang pakai id manual)';

    public function handle()
    {
        if (DB::getDriverName() !== 'mysql') {
            $this->warn('Perintah ini hanya untuk MySQL.');
            return 0;
        }

        try {
            DB::statement('ALTER TABLE `migrations` MODIFY COLUMN `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY');
            $this->info('Tabel migrations sudah diperbaiki (id AUTO_INCREMENT). Jalankan: php artisan migrate');
        } catch (\Exception $e) {
            $this->error('Gagal: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
