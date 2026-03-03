<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMoreFieldsToTblSpeakers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_speakers', function (Blueprint $table) {
            if (!Schema::hasColumn('tbl_speakers', 'email')) {
                $table->string('email')->nullable();
            }
            if (!Schema::hasColumn('tbl_speakers', 'phone')) {
                $table->string('phone', 50)->nullable();
            }
            if (!Schema::hasColumn('tbl_speakers', 'website')) {
                $table->string('website')->nullable();
            }
            if (!Schema::hasColumn('tbl_speakers', 'short_bio')) {
                $table->string('short_bio')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_speakers', function (Blueprint $table) {
            $columns = ['email', 'phone', 'website', 'short_bio'];
            foreach ($columns as $col) {
                if (Schema::hasColumn('tbl_speakers', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
}
