<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrainingRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('training_requests', function (Blueprint $table) {
            $table->id();
            $table->dateTime('date_from')->useCurrent();
            $table->dateTime('date_to')->nullable();
            $table->bigInteger('course_id')->nullable()->unsigned();
            $table->bigInteger('trainee_id')->nullable()->unsigned();
            $table->bigInteger('trainer_id')->nullable()->unsigned();
            $table->bigInteger('store_id')->unsigned();
            $table->timestamps();
            $table->foreign('course_id')->references('id')->on('courses');
            $table->foreign('trainee_id')->references('id')->on('users');
            $table->foreign('trainer_id')->references('id')->on('users');
            $table->foreign('store_id')->references('id')->on('stores');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('training_requests');
    }
}
