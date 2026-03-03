<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class FixTblTopicSpeakerAutoIncrement extends Migration
{
    /**
     * Run the migrations.
     * tbl_topic_speaker: topic_speaker_id has no default. Make it PK + AUTO_INCREMENT.
     */
    public function up()
    {
        if (!Schema::hasTable('tbl_topic_speaker') || !Schema::hasColumn('tbl_topic_speaker', 'topic_speaker_id')) {
            return;
        }

        $driver = Schema::getConnection()->getDriverName();
        if ($driver !== 'mysql') {
            return;
        }

        // Fill topic_speaker_id for existing rows so we can make it PK
        $maxId = DB::table('tbl_topic_speaker')->max('topic_speaker_id');
        $start = is_numeric($maxId) ? (int) $maxId + 1 : 1;
        $rows = DB::table('tbl_topic_speaker')->orderBy('speaker_id')->orderBy('topic_id')->get();
        foreach ($rows as $i => $row) {
            DB::table('tbl_topic_speaker')
                ->where('speaker_id', $row->speaker_id)
                ->where('topic_id', $row->topic_id)
                ->update(['topic_speaker_id' => $start + $i]);
        }

        // Drop existing primary key (could be composite or on topic_speaker_id)
        $pk = DB::select("SELECT CONSTRAINT_NAME FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tbl_topic_speaker' AND CONSTRAINT_TYPE = 'PRIMARY KEY'");
        if (!empty($pk)) {
            DB::statement('ALTER TABLE tbl_topic_speaker DROP PRIMARY KEY');
        }

        // Ensure topic_speaker_id has values, then make it PK with AUTO_INCREMENT
        DB::statement('ALTER TABLE tbl_topic_speaker MODIFY topic_speaker_id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY');
        DB::statement('ALTER TABLE tbl_topic_speaker ADD UNIQUE KEY tbl_topic_speaker_speaker_topic_unique (speaker_id, topic_id)');
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        if (!Schema::hasTable('tbl_topic_speaker') || !Schema::hasColumn('tbl_topic_speaker', 'topic_speaker_id')) {
            return;
        }
        $driver = Schema::getConnection()->getDriverName();
        if ($driver !== 'mysql') {
            return;
        }
        DB::statement('ALTER TABLE tbl_topic_speaker DROP INDEX tbl_topic_speaker_speaker_topic_unique');
        DB::statement('ALTER TABLE tbl_topic_speaker DROP PRIMARY KEY');
        DB::statement('ALTER TABLE tbl_topic_speaker ADD PRIMARY KEY (speaker_id, topic_id)');
        DB::statement('ALTER TABLE tbl_topic_speaker MODIFY topic_speaker_id INT UNSIGNED NOT NULL');
    }
}
