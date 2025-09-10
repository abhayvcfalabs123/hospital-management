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
        Schema::table('exam_exam_type', function (Blueprint $table) {
            if (!Schema::hasColumn('exam_exam_type', 'material_id')) {
                $table->unsignedBigInteger('material_id')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('exam_exam_type', function (Blueprint $table) {
            if (Schema::hasColumn('exam_exam_type', 'material_id')) {
                $table->dropColumn('material_id');
            }
        });
    }
};
