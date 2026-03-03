<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCvAndExtraSpeakerFields extends Migration
{
    public function up()
    {
        Schema::table('tbl_speakers', function (Blueprint $table) {
            if (!Schema::hasColumn('tbl_speakers', 'cv_path')) {
                $table->string('cv_path')->nullable();
            }
            if (!Schema::hasColumn('tbl_speakers', 'location')) {
                $table->string('location')->nullable();
            }
            if (!Schema::hasColumn('tbl_speakers', 'experience_years')) {
                $table->string('experience_years', 50)->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('tbl_speakers', function (Blueprint $table) {
            foreach (['cv_path', 'location', 'experience_years'] as $col) {
                if (Schema::hasColumn('tbl_speakers', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
}
