<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tbl_user_info', function (Blueprint $table) {
            $table->integer('user_id', true)->primary();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('company', 100)->nullable();
            $table->string('profile_image_path', 200)->nullable();
            $table->string('thumbnail', 200)->nullable();
            $table->string('cover_image_path', 200)->nullable();
            $table->string('address', 100)->nullable();
            $table->string('location', 100)->nullable();
            $table->decimal('longitude', 10, 8)->nullable();
            $table->decimal('latitude', 11, 8)->nullable();
            $table->timestamps();
        });

        $users = [
            [
                'first_name' => 'Channa',
                'last_name' => 'No',
                'gender' => 'male'
            ],
        ];
        foreach ($users as $user) {
            DB::table('tbl_user_info')->insert($user);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_user_info');
    }
};
