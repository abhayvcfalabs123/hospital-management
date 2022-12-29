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

        Schema::table('auth', function (Blueprint $table) {
            $table->unsignedBigInteger('last_selected_company')->nullable();
            $table->foreign('last_selected_company')
            ->references('id')->on('companies');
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
        Schema::table('auth', function (Blueprint $table) {
            $table->dropColumn('last_selected_company');
        });
    }
};
