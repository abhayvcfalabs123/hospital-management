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
        if (!Schema::hasTable('customers')) {

            Schema::create('customers', function (Blueprint $table) {
                $table->id();
                $table->bigInteger('companies_id')->nullable();
                $table->integer('company_name')->nullable();
                $table->string('first_name')->nullable();
                $table->integer('last_name')->nullable();
                $table->integer('email')->nullable();
                $table->integer('vat_number')->nullable();
                $table->integer('fiscal_code')->nullable();
                $table->Integer('is_customer')->nullable();
                $table->integer('is_supplier')->nullable();
                $table->integer('phone1')->nullable();
                $table->integer('phone2')->nullable();
                $table->integer('user_image')->nullable();
                $table->integer('user_thumbnail')->nullable();
                $table->integer('contact_type')->default('0')->comment('0:customer,1:company',);
                $table->integer('recipient_code')->nullable();
                $table->integer('tarif_id')->nullable();
                $table->integer('email_pec')->nullable();
                $table->Integer('is_deleted')->default('0')->comment('1:Deleted, 0:Not deleted');
                $table->dateTime('created_at')->nullable();
                $table->dateTime('updated_at')->nullable();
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
        Schema::dropIfExists('customers');
    }
};
