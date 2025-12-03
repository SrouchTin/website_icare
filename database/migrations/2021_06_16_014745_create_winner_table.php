<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWinnerTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('winner', function (Blueprint $table) {
            $table->increments('winner_id');

            $table->string('winner_name_en');
            $table->string('winner_sub_name_en');
            $table->string('company_name_en');
            $table->string('customer_name_en');
            $table->longText('winner_shortText_en');
            $table->longText('winner_longText_en');

            $table->string('winner_name_kh');
            $table->string('winner_sub_name_kh');
            $table->string('company_name_kh');
            $table->string('customer_name_kh');
            $table->longText('winner_shortText_kh');
            $table->longText('winner_longText_kh');

            $table->string('customer_phone');
            $table->string('price');
            $table->date('winner_date');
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
        Schema::dropIfExists('winner');
    }
}
