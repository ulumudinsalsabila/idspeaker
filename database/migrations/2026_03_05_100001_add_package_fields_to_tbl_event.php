<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPackageFieldsToTblEvent extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_event', function (Blueprint $table) {
            if (!Schema::hasColumn('tbl_event', 'short_description')) {
                $table->string('short_description', 500)->nullable()->after('description');
            }
            if (!Schema::hasColumn('tbl_event', 'location_type')) {
                $table->string('location_type', 50)->nullable()->after('short_description')->comment('online, offline, hybrid');
            }
            if (!Schema::hasColumn('tbl_event', 'duration_days')) {
                $table->unsignedTinyInteger('duration_days')->nullable()->after('location_type');
            }
            if (!Schema::hasColumn('tbl_event', 'duration_sessions')) {
                $table->unsignedTinyInteger('duration_sessions')->nullable()->after('duration_days');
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
        Schema::table('tbl_event', function (Blueprint $table) {
            $columns = ['short_description', 'location_type', 'duration_days', 'duration_sessions'];
            foreach ($columns as $col) {
                if (Schema::hasColumn('tbl_event', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
}
