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
        Schema::table('tbl_geography', function (Blueprint $table) {
            $table->foreign(['id_parent'], 'tbl_geography_ibfk_1')->references(['id_geography'])->on('tbl_geography')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tbl_geography', function (Blueprint $table) {
            $table->dropForeign('tbl_geography_ibfk_1');
        });
    }
};