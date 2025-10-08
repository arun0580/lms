<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTraineeTests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('trainee_tests', function (Blueprint $table) {
            $table->timestamp('test_start')->nullable()->after('course_id');
            $table->enum('test_status', ['start','finished','pass','fail'])->default('start')->after('test_start');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('trainee_tests', function (Blueprint $table) {
            $table->dropColumn('test_start');
            $table->dropColumn('test_status');
        });
    }
}
