<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class ChangeBasePriceToUnsignedBigintTblSpeakers extends Migration
{
    /**
     * Run the migrations.
     * base_price dipakai untuk fee speaker (IDR). Nilai 500jt+ out of range untuk MEDIUMINT/INT kecil.
     */
    public function up()
    {
        if (!Schema::hasTable('tbl_speakers')) {
            return;
        }

        if (!Schema::hasColumn('tbl_speakers', 'base_price')) {
            Schema::table('tbl_speakers', function (Blueprint $table) {
                $table->unsignedBigInteger('base_price')->nullable();
            });
        } else {
            //Mysql
            // DB::statement('ALTER TABLE tbl_speakers MODIFY base_price BIGINT UNSIGNED NULL');
            // Postgre
            DB::statement('ALTER TABLE tbl_speakers ALTER COLUMN base_price TYPE BIGINT');
        }

        // DB::statement('ALTER TABLE `tbl_speakers` MODIFY COLUMN `base_price` BIGINT UNSIGNED NULL DEFAULT NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        DB::statement('ALTER TABLE `tbl_speakers` MODIFY COLUMN `base_price` INT UNSIGNED NULL DEFAULT NULL');
    }
}
