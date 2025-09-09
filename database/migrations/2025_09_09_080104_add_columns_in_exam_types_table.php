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
        Schema::table('exam_types', function (Blueprint $table) {
            if (!Schema::hasColumn('exam_types', 'material_id')) {
                $table->unsignedBigInteger('material_id')->after('code')->nullable();
            }
            if (!Schema::hasColumn('exam_types', 'anatomical_site_title')) {
                $table->string('anatomical_site_title')->after('material_id')->nullable();
            }
            if (!Schema::hasColumn('exam_types', 'anatomical_site_id')) {
                $table->string('anatomical_site_id')->after('anatomical_site_title')->nullable();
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
        Schema::table('exam_types', function (Blueprint $table) {
            if (Schema::hasColumn('exam_types', 'material_id')) {
                $table->dropColumn('material_id');
            }
            if (Schema::hasColumn('exam_types', 'anatomical_site_title')) {
                $table->dropColumn('anatomical_site_title');
            }
            if (Schema::hasColumn('exam_types', 'anatomical_site_id')) {
                $table->dropColumn('anatomical_site_id');
            }
        });
    }
};
