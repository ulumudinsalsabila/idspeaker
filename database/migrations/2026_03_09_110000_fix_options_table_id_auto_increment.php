<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class FixOptionsTableIdAutoIncrement extends Migration
{
    /**
     * Run the migrations.
     * Memastikan kolom id pada tabel options AUTO_INCREMENT agar insert tanpa id (via Option model) tidak error.
     *
     * @return void
     */
    public function up()
    {
        $driver = DB::getDriverName();
        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE options MODIFY id INT UNSIGNED NOT NULL AUTO_INCREMENT');
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Tidak revert; tabel options tetap pakai increments dari create_options_table
    }
}
