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
     public function up(): void
    {
        if (!Schema::hasTable('appointments')) {
            Schema::create('appointments', function (Blueprint $table) {
                $table->id();

                $table->integer('doctor_id');
                $table->integer('customer_id');
                $table->integer('specialization_id');
                $table->integer('company_id');

                $table->date('appointment_date');
                $table->time('appointment_time');

                $table->string('visit_type');
                $table->text('notes')->nullable();
                $table->decimal('cost', 10, 2)->nullable();
                $table->string('status')->nullable();
                $table->integer('created_by')->nullable();

                $table->timestamps();
                $table->softDeletes();


            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
