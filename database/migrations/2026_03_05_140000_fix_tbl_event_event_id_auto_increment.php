<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class FixTblEventEventIdAutoIncrement extends Migration
{
    /**
     * Run the migrations.
     * tbl_event.event_id must be AUTO_INCREMENT so INSERT without event_id works.
     *
     * @return void
     */
    public function up()
    {
        $driver = DB::getDriverName();
        if ($driver === 'mysql') {
            // AUTO_INCREMENT column must be a key; ensure event_id is primary and auto
            DB::statement('ALTER TABLE tbl_event MODIFY event_id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY');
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
            DB::statement('ALTER TABLE tbl_event MODIFY event_id INT UNSIGNED NOT NULL');
        }
    }
}
