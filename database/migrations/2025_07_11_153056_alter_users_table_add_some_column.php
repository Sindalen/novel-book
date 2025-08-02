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
        Schema::table('users', function (Blueprint $table) {
            // $table->tinyInteger('user_role')->comment('1:Admin, 2: Reader, 3: Author');
            $table->string('user_profile')->nullable();
            $table->string('user_cover', 255)->nullable();
            $table->string('full_name', 255)->nullable();
            $table->string('username', 255)->nullable()->unique();
            $table->string('phone_number', 255)->nullable();
            $table->text('bio')->nullable();
            $table->string('email', 255)->nullable()->change();
            $table->tinyInteger('gender')->tinyInteger()->nullable()->comment('1: Male, 2: Female, 3: Custom');
            $table->date('date_of_birth')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'user_role',
                'user_profile',
                'user_cover',
                'full_name',
                'username',
                'phone_number',
                'bio'
            ]);
            $table->string('email', 255)->change();
        });
    }
};
