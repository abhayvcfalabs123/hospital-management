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
        if (!Schema::hasColumn('doctor_info', 'specialization_id')) {
            Schema::table('doctor_info', function (Blueprint $table) {
                $table->unsignedInteger('specialization_id')->after('id'); // adjust position if needed
                $table->foreign('specialization_id')
                    ->references('id')
                    ->on('categories')
                    ->onDelete('cascade');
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
         if (Schema::hasColumn('doctor_info', 'specialization_id')) {
            Schema::table('doctor_info', function (Blueprint $table) {
                $table->dropForeign(['specialization_id']);
                $table->dropColumn('specialization_id');
            });
        }
    }
};
