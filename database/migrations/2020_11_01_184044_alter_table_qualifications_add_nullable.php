<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterTableQualificationsAddNullable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('qualifications', function (Blueprint $table) {
            $table->string('qualification')->nullable(true)->change();
            $table->string('specialization')->nullable(true)->change();
            $table->string('duration')->nullable(true)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('qualifications', function (Blueprint $table) {
            $table->string('qualification')->nullable(false)->change();
            $table->string('specialization')->nullable(false)->change();
            $table->string('duration')->nullable(falses)->change();
        });
    }
}
