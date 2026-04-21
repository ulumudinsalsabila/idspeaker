<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateViewTrendingTopicsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('view_trending_topics', function (Blueprint $table) {
            $table->integer('trending_topic_id')->nullable();
            $table->string('trending_title')->nullable();
            $table->integer('topic_id')->nullable();
            $table->string('topic_name')->nullable();
            $table->text('description')->nullable();
            $table->string('trending_slug')->nullable();
            $table->integer('views')->nullable();
            $table->text('img_path')->nullable();

            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('view_trending_topics');
    }
}
