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
        Schema::create('exam_exam_type', function (Blueprint $table) {
            $table->id();
            $table->integer('exam_id');
            $table->integer('exam_type_id');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
          if (Schema::hasTable('exam_exam_type')) {
        Schema::dropIfExists('exam_exam_type');
        }
    }
};
