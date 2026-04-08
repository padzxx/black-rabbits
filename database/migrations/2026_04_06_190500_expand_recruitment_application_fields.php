<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('recruitment_applications', function (Blueprint $table) {
            $table->string('discord_name')->nullable()->after('discord_handle');
            $table->string('character_name')->nullable()->after('discord_name');
            $table->string('main_pilot_name')->nullable()->after('character_name');
            $table->string('timezone_region')->nullable()->after('timezone');
            $table->string('joining_with_main')->nullable()->after('skill_points');
            $table->string('omega_account')->nullable()->after('joining_with_main');
            $table->string('guristas_standing')->nullable()->after('omega_account');
            $table->string('zkill_link')->nullable()->after('guristas_standing');
            $table->string('referred')->nullable()->after('zkill_link');
            $table->string('referred_by')->nullable()->after('referred');
            $table->text('motivation')->nullable()->after('why_join');
            $table->text('about_you')->nullable()->after('motivation');
            $table->json('alts')->nullable()->after('about_you');
            $table->json('alt_character_ids')->nullable()->after('alts');
        });
    }

    public function down(): void
    {
        Schema::table('recruitment_applications', function (Blueprint $table) {
            $table->dropColumn([
                'discord_name',
                'character_name',
                'main_pilot_name',
                'timezone_region',
                'joining_with_main',
                'omega_account',
                'guristas_standing',
                'zkill_link',
                'referred',
                'referred_by',
                'motivation',
                'about_you',
                'alts',
                'alt_character_ids',
            ]);
        });
    }
};
