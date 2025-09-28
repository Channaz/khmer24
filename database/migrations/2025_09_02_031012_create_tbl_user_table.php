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
        Schema::create('tbl_user', function (Blueprint $table) {
            $table->integer('user_id',true)->primary();
            $table->string('email', 100)->unique();
            $table->string('log_phone_number', 100);
            $table->string('password', 100);
            $table->boolean('is_active')->default(true);
            $table->integer('social_provider_id')->nullable();
            $table->enum('social_provider_type', ['google', 'facebook'])->nullable();
            $table->string('auth_token', 100);
            $table->string('rem_expiry')->nullable();
            $table->string('username_show', 100)->nullable();
            $table->string('username', 100)->nullable();
            $table->boolean('is_verified')->default(false);
            $table->integer('updated_by')->nullable();
            $table->integer('created_by')->nullable();
            $table->timestamps();
        });

        $users = [
            [
                'email' => 'channa@gmail.com',
                'log_phone_number' => md5(md5(md5('012345678'))),
                'password' => md5(md5(md5('channa'))),
                'auth_token' => md5(md5(md5('channa' . 'channa'))),
                'username_show' => 'channa',
                'username' => md5(md5(md5('channa'))),
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => Carbon\Carbon::now()->toDateTimeString(),
                'updated_at' => Carbon\Carbon::now()->toDateTimeString(),
            ],
        ];
        foreach ($users as $user) {
            DB::table('tbl_user')->insert($user);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbl_user');
    }
};
