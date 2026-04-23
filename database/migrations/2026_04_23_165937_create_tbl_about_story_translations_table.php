<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblAboutStoryTranslationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_about_story_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('about_story_id')->constrained('tbl_about_story')->cascadeOnDelete();
            $table->string('locale', 5);

            $table->string('title')->nullable();
            $table->text('description')->nullable();

            $table->timestamps();

            $table->unique(['about_story_id', 'locale']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_about_story_translations');
    }
}
