<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('github_id')->nullable()->unique()->after('email');
            $table->string('channel_name')->nullable()->after('password');
            $table->string('channel_description')->nullable()->after('channel_name');
            $table->string('avatar')->nullable()->after('channel_description');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['github_id', 'channel_name', 'channel_description', 'avatar']);
        });
    }
};