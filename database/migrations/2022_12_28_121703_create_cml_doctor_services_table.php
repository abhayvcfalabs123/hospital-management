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
        if (!Schema::hasTable('cml_doctor_services')) {
        Schema::create('cml_doctor_services', function (Blueprint $table) {
            $table->id();
            $table->integer('doctor_id');
            $table->integer('sub_specialization');
            $table->float('amount', 8, 2);
            $table->float('percent', 8, 2);
            $table->timestamps();
            $table->softDeletes();
        });
    }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cml_doctor_services');
    }
};
