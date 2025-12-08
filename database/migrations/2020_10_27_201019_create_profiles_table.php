<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProfilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('user_id');
            $table->string('name');
            $table->string('photo');
            $table->string('description');
            $table->integer('class_year');
            $table->date('dob');
            $table->string('gender');
            $table->string('marital_status')->comment('Yes, No');
            $table->string('nationality');
            $table->integer('std_code');
            $table->integer('phone_no');
            $table->string('email');
            $table->string('current_residence');
            $table->string('status')->comment('0 - Pending, 1 - Approved, 2 - Rejected');
            $table->softDeletes();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onUpdate('CASCADE')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('profiles');
    }
}
