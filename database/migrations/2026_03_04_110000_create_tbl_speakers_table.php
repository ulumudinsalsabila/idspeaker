<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblSpeakersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_speakers', function (Blueprint $table) {
            $table->bigIncrements('speaker_id');
            $table->string('speaker_name');
            $table->text('description')->nullable();
            $table->string('profession')->nullable();
            $table->string('instagram', 100)->nullable();
            $table->string('facebook', 100)->nullable();
            $table->string('twitter', 100)->nullable();
            $table->string('linkedin', 100)->nullable();
            $table->text('img_speaker')->nullable();
            $table->string('slug')->nullable();
            $table->string('user_id', 10)->nullable();
            $table->unsignedBigInteger('base_price')->nullable();

            $table->string('email', 191)->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('website', 191)->nullable();
            $table->string('short_bio', 191)->nullable();
            $table->string('cv_path', 191)->nullable();
            $table->string('location', 191)->nullable();
            $table->string('experience_years', 50)->nullable();
            $table->string('youtube', 191)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_speakers');
    }
}
