<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Appstract\Options\Option;

class BankAccountOptionsSeeder extends Seeder
{
    /**
     * Seed opsi nomor rekening dan nama bank untuk informasi pembayaran.
     * Hanya menambah jika key belum ada. Pakai insert manual dengan id eksplisit
     * supaya kompatibel dengan environment yang punya tabel options tanpa AUTO_INCREMENT pada id.
     * Bisa dijalankan: php artisan db:seed --class=BankAccountOptionsSeeder
     * Nilai bisa diubah via Dashboard > Settings (Options).
     *
     * @return void
     */
    public function run()
    {
        $options = [
            ['key' => 'BankAccountNumber', 'value' => ''],
            ['key' => 'BankName', 'value' => 'BCA a/n Lifeguru'],
        ];

        foreach ($options as $option) {
            if (Option::where('key', $option['key'])->exists()) {
                continue;
            }
            $maxId = (int) DB::table('options')->max('id');
            $value = is_string($option['value']) ? json_encode($option['value']) : $option['value'];
            DB::table('options')->insert([
                'id'    => $maxId + 1,
                'key'   => $option['key'],
                'value' => $value,
            ]);
        }
    }
}
