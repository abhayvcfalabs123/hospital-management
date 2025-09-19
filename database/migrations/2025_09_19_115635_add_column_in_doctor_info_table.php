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
        Schema::table('doctor_info', function (Blueprint $table) {
            $table->unsignedBigInteger('auth_id')->after('id')->nullable();

            // Add foreign key constraint
            $table->foreign('auth_id')
                  ->references('id')->on('auth')
                  ->onDelete('set null')  // when auth user is deleted, set doctor_info.auth_id to NULL
                  ->onUpdate('cascade'); // keep updated if auth.id changes
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('doctor_info', function (Blueprint $table) {
            $table->dropColumn('auth_id');
        });
    }
};
