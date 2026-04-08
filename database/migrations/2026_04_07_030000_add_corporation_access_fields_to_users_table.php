<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->text('corporation_access_token')->nullable()->after('eve_refresh_token');
            $table->text('corporation_refresh_token')->nullable()->after('corporation_access_token');
            $table->timestamp('corporation_access_token_expires_at')->nullable()->after('corporation_refresh_token');
            $table->json('corporation_permissions')->nullable()->after('corporation_access_token_expires_at');
            $table->timestamp('corporation_authorized_at')->nullable()->after('corporation_permissions');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'corporation_access_token',
                'corporation_refresh_token',
                'corporation_access_token_expires_at',
                'corporation_permissions',
                'corporation_authorized_at',
            ]);
        });
    }
};
