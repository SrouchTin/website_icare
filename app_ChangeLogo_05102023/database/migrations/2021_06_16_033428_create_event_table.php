<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEventTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('event', function (Blueprint $table) {
            $table->increments('event_id');

            $table->string('event_name_en');
            $table->longText('event_longText_en');
            $table->longText('event_shortText_en');
            $table->string('event_image_en');

            $table->string('event_name_kh');
            $table->longText('event_longText_kh');
            $table->longText('event_shortText_kh');
            $table->string('event_image_kh');

            $table->date('event_date');
            $table->integer('event_status');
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
        Schema::dropIfExists('event');
    }
}
