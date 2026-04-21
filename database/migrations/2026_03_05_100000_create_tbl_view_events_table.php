<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblViewEventsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('view_events', function (Blueprint $table) {

            $table->unsignedInteger('event_id')->nullable();
            $table->string('event_name')->nullable();
            $table->timestamp('reservation_date')->nullable();

            $table->integer('event_category_id')->nullable();
            $table->string('event_category_name', 50)->nullable();

            $table->integer('topic_id')->nullable();
            $table->string('topic_name')->nullable();

            $table->integer('topic_category_id')->nullable();
            $table->string('topic_category_name')->nullable();

            $table->text('description')->nullable();

            $table->integer('status_id')->nullable();
            $table->text('status_name')->nullable();

            $table->integer('payment_id')->nullable();
            $table->string('payment_method')->nullable();

            $table->string('organizer')->nullable();

            $table->boolean('is_package_program')->nullable();

            $table->decimal('price', 10, 2)->nullable();

            $table->string('user_reservation_id', 10)->nullable();
            $table->string('slug')->nullable();

            $table->unsignedInteger('schedule_id')->nullable();
            $table->string('session_name')->nullable();

            $table->boolean('is_offline')->nullable();

            $table->text('address')->nullable();

            $table->date('session_date')->nullable();
            $table->time('time_start')->nullable();
            $table->time('time_end')->nullable();

            $table->text('speakers')->nullable();

            $table->bigInteger('summary_schedule')->nullable();
            $table->bigInteger('summary_days')->nullable();

            $table->string('summary_type', 7)->nullable();

            $table->text('event_poster')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('view_events');
    }
}
