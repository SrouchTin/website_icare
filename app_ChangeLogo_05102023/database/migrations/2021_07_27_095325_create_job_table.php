<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJobTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('job', function (Blueprint $table) {
            $table->increments('job_id');

            $table->string('job_name_en');
            $table->longText('job_responsibility_en');
            $table->longText('job_requirement_en');

            $table->string('job_name_kh');
            $table->longText('job_responsibility_kh');
            $table->longText('job_requirement_kh');

            $table->string('job_position');
            $table->date('job_close_date');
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
        Schema::dropIfExists('job');
    }
}
