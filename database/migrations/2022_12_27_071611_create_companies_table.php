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
        if (!Schema::hasTable('companies')) {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('subtitle')->nullable();
            $table->string('vat')->nullable();
            $table->string('company_number')->nullable();
            $table->string('website')->nullable();
            $table->integer('business_sector')->nullable();

            $table->unsignedBigInteger('owner')->nullable();
            $table->foreign('owner')
            ->references('id')->on('auth');

            $table->tinyInteger('multi_warehouse')->default('0');
            $table->string('logo_uri')->nullable();
            $table->string('withholding')->nullable();
            $table->float('withholding_on')->nullable();
            $table->string('contribution_text')->nullable();
            $table->float('contribution_rate')->nullable();
            $table->tinyInteger('contribution_withholding')->nullable();
            $table->string('tax_regime')->nullable();
            $table->integer('pension_fund')->nullable();
            $table->string('fiscal_code')->nullable();
            $table->tinyInteger('is_delete')->default('0');
            $table->integer('witholding_tax_visibility')->default('0')->comment('1: show_witholding_tax 0: hide_witholding_tax',);
            $table->integer('is_professional_document')->default('0');
            $table->string('default_numeration')->nullable();
            $table->integer('last_type_of_document_loaded_id')->nullable();
            $table->tinyInteger('company_pa')->default('0');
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
        Schema::dropIfExists('companies');
    }
};
