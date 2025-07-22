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
        Schema::table('exam_types', function (Blueprint $table) {
            $table->string('code')->nullable();
            $table->string('is_reportable')->nullable();
            $table->string('processing_days')->nullable();
            
            
            $table->string('unit')->nullable();
            $table->float('min_value')->nullable();
            $table->float('max_value')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('exam_types', function (Blueprint $table) {
            $table->dropColumn([
                'code',
                'unit',
                'min_value',
                'max_value',
                'is_reportable',
                'processing_days'
            ]);
        });
    }
};
