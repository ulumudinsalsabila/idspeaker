<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class FixTblScheduleScheduleIdAutoIncrement extends Migration
{
    /**
     * Run the migrations.
     * tbl_schedule.schedule_id must be AUTO_INCREMENT so INSERT without schedule_id works.
     *
     * @return void
     */
    public function up()
    {
        $driver = DB::getDriverName();
        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE tbl_schedule MODIFY schedule_id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY');
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $driver = DB::getDriverName();
        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE tbl_schedule MODIFY schedule_id INT UNSIGNED NOT NULL');
        }
    }
}
