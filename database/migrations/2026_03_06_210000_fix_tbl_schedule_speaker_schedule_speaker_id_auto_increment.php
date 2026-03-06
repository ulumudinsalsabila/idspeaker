<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class FixTblScheduleSpeakerScheduleSpeakerIdAutoIncrement extends Migration
{
    /**
     * Run the migrations.
     * tbl_schedule_speaker.schedule_speaker_id must be AUTO_INCREMENT so INSERT without schedule_speaker_id works.
     *
     * @return void
     */
    public function up()
    {
        $driver = DB::getDriverName();
        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE tbl_schedule_speaker MODIFY schedule_speaker_id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY');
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
            DB::statement('ALTER TABLE tbl_schedule_speaker MODIFY schedule_speaker_id INT UNSIGNED NOT NULL');
        }
    }
}
