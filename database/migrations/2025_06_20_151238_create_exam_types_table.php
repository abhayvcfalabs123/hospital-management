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
    if (!Schema::hasTable('exam_types')) {
        Schema::create('exam_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_category_id')
                  ->constrained('exam_categories')
                  ->onDelete('cascade');

            $table->string('name');
            $table->decimal('price', 8, 2)->nullable();
            $table->integer('duration_hours')->nullable();
            $table->text('instructions')->nullable();
            $table->string('sample_type')->nullable();

            $table->softDeletes();
            $table->timestamps();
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

        Schema::dropIfExists('exam_types');
    }
};
