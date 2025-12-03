<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBod extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bod', function (Blueprint $table) {
            $table->increments('bod_id');

            $table->string('bod_name_en');
            $table->string('bod_position_en');
            $table->string('bod_image_en');

            $table->string('bod_name_kh');
            $table->string('bod_position_kh');
            $table->string('bod_image_kh');

            $table->date('bod_date');
            $table->integer('bod_status');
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
        Schema::dropIfExists('bod');
    }
}
