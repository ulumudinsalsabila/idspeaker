<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class BankAccountOptionsSeeder extends Seeder
{
    /**
     * Seed opsi nomor rekening dan nama bank untuk informasi pembayaran.
     * Hanya menambah jika key belum ada. Bisa dijalankan:
     *   php artisan db:seed --class=BankAccountOptionsSeeder
     * Nilai bisa diubah via Dashboard > Settings (Options).
     *
     * @return void
     */
    public function run()
    {
        if (!option_exists('BankAccountNumber')) {
            option(['BankAccountNumber' => '']);
        }
        if (!option_exists('BankName')) {
            option(['BankName' => 'BCA a/n Lifeguru']);
        }
    }
}
