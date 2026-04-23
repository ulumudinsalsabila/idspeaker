<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblAboutMainTranslationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_about_main_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('about_main_id')->constrained('tbl_about_main')->cascadeOnDelete();
            $table->string('locale', 5); // id, en

            $table->string('breadcrumb_title')->nullable();
            $table->string('section_title')->nullable();
            $table->text('section_content')->nullable();
            $table->string('story_title')->nullable();
            $table->string('story_subtitle')->nullable();
            $table->string('testimonial_title')->nullable();
            $table->string('testimonial_subtitle')->nullable();

            $table->timestamps();

            $table->unique(['about_main_id', 'locale']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_about_main_translations');
    }
}
