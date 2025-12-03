<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTblWhoServeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_who_serve', function (Blueprint $table) {
            $table->increments('partner_id');
            
            $table->string('partner_name_en');
            $table->longText('partner_longText_en');
            $table->longText('partner_shortText_en');
            $table->string('partner_image_en');

            $table->string('partner_name_kh');
            $table->longText('partner_longText_kh');
            $table->longText('partner_shortText_kh');
            $table->string('partner_image_kh');

            $table->date('partner_date');
            $table->integer('partner_status');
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
        Schema::dropIfExists('tbl_who_serve');
    }
}
