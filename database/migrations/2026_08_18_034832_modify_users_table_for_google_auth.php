<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'password')) {
            Schema::drop('users');

            Schema::create('users', function (Blueprint $table) {
                $table->string('email', 100)->primary();
                $table->string('google_id', 100)->unique();
                $table->string('name', 100)->nullable();
                $table->string('avatar', 255)->nullable();
                $table->string('role', 50)->nullable();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('sessions') && Schema::hasColumn('sessions', 'user_id')) {
            Schema::table('sessions', function (Blueprint $table) {
                $table->string('user_id', 100)->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        //
    }
};
