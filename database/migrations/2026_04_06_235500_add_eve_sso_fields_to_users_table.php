<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('eve_character_id')->nullable()->unique()->after('email');
            $table->string('eve_character_name')->nullable()->after('eve_character_id');
            $table->text('eve_access_token')->nullable()->after('discord_webhook_url');
            $table->text('eve_refresh_token')->nullable()->after('eve_access_token');
            $table->timestamp('eve_access_token_expires_at')->nullable()->after('eve_refresh_token');
            $table->timestamp('last_login_at')->nullable()->after('eve_access_token_expires_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'eve_character_id',
                'eve_character_name',
                'eve_access_token',
                'eve_refresh_token',
                'eve_access_token_expires_at',
                'last_login_at',
            ]);
        });
    }
};
