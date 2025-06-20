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

                $table->foreignId('doctor_id')->constrained('doctor_info')->onDelete('cascade');
                $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
                $table->foreignId('specialization_id')->constrained('categories')->onDelete('cascade');
                $table->foreignId('company_id')->constrained('companies')->onDelete('cascade');

                $table->date('appointment_date');
                $table->time('appointment_time');

                $table->string('visit_type');
                $table->text('notes')->nullable();
                $table->decimal('cost', 10, 2)->nullable();
                $table->string('status')->nullable();
                $table->string('created_by')->nullable();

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
