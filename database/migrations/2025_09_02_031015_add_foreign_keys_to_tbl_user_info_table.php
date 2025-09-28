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
            $table->foreign(['user_id'], 'tbl_user_info_ibfk_1')->references(['user_id'])->on('tbl_user')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tbl_user_info', function (Blueprint $table) {
            $table->dropForeign('tbl_user_info_ibfk_1');
        });
    }
};
