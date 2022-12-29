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
        if (!Schema::hasTable('categories')) {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->integer('parent_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->foreign('company_id')
            ->references('id')->on('companies')->onDelete('cascade');
            $table->integer('status')->default('1')->comment('1:Active,0:Inactive',);
            $table->integer('is_deleted')->default('0')->comment('1:Deleted:Not deleted',);
            $table->timestamp('created_at')->nullable();;
            $table->timestamp('modified_at')->useCurrent();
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
        Schema::dropIfExists('categories');
    }
};
