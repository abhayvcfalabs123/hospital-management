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
        Schema::table('exams', function (Blueprint $table) {
            if (!Schema::hasColumn('exams', 'identification_id')) {
                $table->string('identification_id')->after('customer_id');
            }
            if (!Schema::hasColumn('exams', 'label_data')) {
                $table->longText('label_data')->nullable()->after('identification_id');
            }
            if (!Schema::hasColumn('exams', 'codabar')) {
                $table->string('codabar')->nullable()->after('label_data');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('exams', function (Blueprint $table) {
            if (Schema::hasColumn('exams', 'identification_id')) {
                $table->dropUnique(['identification_id']); // drop unique index first
                $table->dropColumn('identification_id');
            }
            if (Schema::hasColumn('exams', 'label_data')) {
                $table->dropColumn('label_data');
            }
            if (Schema::hasColumn('exams', 'codabar')) {
                $table->dropColumn('codabar');
            }
        });
    }
};
