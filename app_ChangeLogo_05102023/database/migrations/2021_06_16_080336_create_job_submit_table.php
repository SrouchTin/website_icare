<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJobSubmitTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('job_submit', function (Blueprint $table) {
            $table->increments('job_submit_id');
            $table->integer('job_id');
            $table->string('job_submit_first_name');
            $table->string('job_submit_last_name');
            $table->string('job_submit_gender');
            $table->string('job_submit_email');
            $table->string('job_submit_phone');
            $table->string('job_submit_CV');
            $table->date('job_submit_date');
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
        Schema::dropIfExists('job_submit');
    }
}
