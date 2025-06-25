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
        if (!Schema::hasTable('exams')) {
            Schema::create('exams', function (Blueprint $table) {
                $table->id();
                $table->integer('created_by');
                $table->integer('company_id');
                $table->integer('customer_id');
                $table->integer('requesting_doctor_id')->nullable();
                $table->integer('exam_category_id');
                $table->date('requested_date')->nullable();
                $table->date('schedule_date')->nullable();
                $table->string('priority')->nullable();
                $table->text('note')->nullable();
                $table->text('instructions')->nullable();
                $table->boolean('reminder')->default(false);
                          $table->string('status')->nullable();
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
        if (Schema::hasTable('exams')) {
        Schema::dropIfExists('exams');
        }
    }
};
