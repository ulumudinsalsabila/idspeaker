<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Appstract\Options\Option;

class SeedBankAccountOptions extends Migration
{
    /**
     * Run the migrations.
     * Menambah opsi nomor rekening dan nama bank untuk informasi pembayaran (email approval, halaman transfer).
     * Nilai bisa diubah via Dashboard > Settings (Options).
     *
     * @return void
     */
    public function up()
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

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Option::whereIn('key', ['BankAccountNumber', 'BankName'])->delete();
    }
}
