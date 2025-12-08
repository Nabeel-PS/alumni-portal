<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterTableUserSchoolLifeChangeAnswerFieldType extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('user_school_life', function (Blueprint $table) {
            $table->text('school_life_answer')->nullable(true)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('user_school_life', function (Blueprint $table) {
            $table->string('school_life_answer')->nullable(false)->change();
        });
    }
}
