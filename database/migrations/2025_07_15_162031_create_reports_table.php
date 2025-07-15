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
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_product_id')->constrained()->onDelete('cascade');
            $table->text('description')->nullable();
            $table->text('diagnosis')->nullable();
            $table->text('prescriptions_and_therapies')->nullable();
            $table->text('report_notes')->nullable();
            $table->string('pdf_path')->nullable();
            $table->date('next_checkup_date')->nullable();
            $table->string('urgent_checkup')->nullable();
            $table->timestamps();

            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reports');
    }
};
