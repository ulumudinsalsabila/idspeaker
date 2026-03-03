<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddYoutubeToTblSpeakers extends Migration
{
    public function up()
    {
        Schema::table('tbl_speakers', function (Blueprint $table) {
            if (!Schema::hasColumn('tbl_speakers', 'youtube')) {
                $table->string('youtube')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('tbl_speakers', function (Blueprint $table) {
            if (Schema::hasColumn('tbl_speakers', 'youtube')) {
                $table->dropColumn('youtube');
            }
        });
    }
}
