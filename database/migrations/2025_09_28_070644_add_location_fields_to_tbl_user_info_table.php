<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tbl_user_info', function (Blueprint $table) {
            $table->integer('province_id')->nullable()->after('location');
            $table->integer('district_id')->nullable()->after('province_id');
            $table->integer('commune_id')->nullable()->after('district_id');
            $table->integer('village_id')->nullable()->after('commune_id');

            // Add foreign key constraints
            $table->foreign('province_id')->references('id_geography')->on('tbl_geography')->onDelete('set null');
            $table->foreign('district_id')->references('id_geography')->on('tbl_geography')->onDelete('set null');
            $table->foreign('commune_id')->references('id_geography')->on('tbl_geography')->onDelete('set null');
            $table->foreign('village_id')->references('id_geography')->on('tbl_geography')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tbl_user_info', function (Blueprint $table) {
            // Drop foreign key constraints first
            $table->dropForeign(['province_id']);
            $table->dropForeign(['district_id']);
            $table->dropForeign(['commune_id']);
            $table->dropForeign(['village_id']);

            // Drop columns
            $table->dropColumn(['province_id', 'district_id', 'commune_id', 'village_id']);
        });
    }
};
