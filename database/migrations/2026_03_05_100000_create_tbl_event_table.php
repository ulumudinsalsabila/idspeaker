<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblEventTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_event', function (Blueprint $table) {
            $table->unsignedInteger('event_id')->primary();
            $table->string('event_name');

            $table->integer('event_category_id')->nullable();
            $table->text('description')->nullable();
            $table->string('short_description', 500)->nullable();

            $table->string('location_type', 50)->nullable()
                  ->comment('online, offline, hybrid');

            $table->unsignedTinyInteger('duration_days')->nullable();
            $table->unsignedTinyInteger('duration_sessions')->nullable();

            $table->integer('status_id')->nullable();
            $table->integer('payment_id')->nullable();

            $table->boolean('is_package_program')->nullable();

            $table->decimal('price', 10, 2)->nullable();

            $table->string('user_reservation_id', 10)->nullable();
            $table->string('slug')->nullable();
            $table->text('event_poster')->nullable();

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
        Schema::dropIfExists('tbl_event');
    }
}
