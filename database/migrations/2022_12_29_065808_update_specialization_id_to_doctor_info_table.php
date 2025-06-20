<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('doctor_info', function (Blueprint $table) {
            $table->integer('specialization_id');
            $table->foreign('specialization_id')->references('id')->on('categories')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (!Schema::hasTable('doctor_info')) {

        Schema::table('doctor_info', function (Blueprint $table) {
            //
            $table->integer('specialization_id');
            $table->foreign('specialization_id')->references('id')->on('categories')->onDelete('cascade');

        });
    }
    }
};
