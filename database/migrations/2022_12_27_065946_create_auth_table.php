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
        if (!Schema::hasTable('auth')) {
        Schema::create('auth', function (Blueprint $table) {
            $table->id();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->enum('active_lang',['it','en','es','de','pt'])->default('it');
            $table->string('email')->nullable();
            $table->string('edit_request_email')->nullable();
            $table->string('domain_id')->default('1');
            $table->string('password')->nullable();
            $table->string('social_login_name')->nullable();
            $table->string('social_login_id')->nullable();
            $table->string('social_login_provider')->nullable();
            $table->json('social_login_response_data')->nullable();
            $table->string('verification_key')->nullable();
            $table->string('verification_status')->default('0');
            $table->string('address')->nullable();
            $table->string('alt_address')->nullable();
            $table->string('phone')->nullable();
            $table->string('auto_login_code')->nullable();
            $table->string('forgot_pwd_code')->nullable();
            $table->string('edit_request_email_code')->nullable();
            $table->string('profile_status')->nullable();
            $table->string('user_profile_image')->nullable();
            $table->string('user_profile_thumb')->nullable();
            $table->unsignedBigInteger('user_type')->nullable();
            $table->foreign('user_type')
            ->references('id')->on('user_types');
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
        Schema::dropIfExists('auth');
    }
};
