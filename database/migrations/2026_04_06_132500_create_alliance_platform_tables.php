<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('corporations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('ticker', 12);
            $table->unsignedBigInteger('eve_corporation_id')->nullable()->unique();
            $table->unsignedBigInteger('eve_alliance_id')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_member')->default(true);
            $table->timestamps();
        });

        Schema::create('pilots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('corporation_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('main_pilot_id')->nullable()->constrained('pilots')->nullOnDelete();
            $table->string('name');
            $table->unsignedBigInteger('eve_character_id')->unique();
            $table->string('portrait_url')->nullable();
            $table->string('character_type')->default('member');
            $table->string('alliance_name')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('last_activity_at')->nullable();
            $table->boolean('is_director')->default(false);
            $table->timestamps();
        });

        Schema::create('recruitment_applications', function (Blueprint $table) {
            $table->id();
            $table->string('pilot_name');
            $table->unsignedBigInteger('eve_character_id')->nullable();
            $table->string('discord_handle')->nullable();
            $table->string('timezone')->nullable();
            $table->string('skill_points')->nullable();
            $table->boolean('is_omega')->default(false);
            $table->string('referral')->nullable();
            $table->text('why_join')->nullable();
            $table->string('status')->default('new');
            $table->string('reviewed_by')->nullable();
            $table->text('review_notes')->nullable();
            $table->timestamp('discord_notified_at')->nullable();
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('member')->after('password');
            $table->json('alliance_permissions')->nullable()->after('role');
            $table->foreignId('corporation_id')->nullable()->after('alliance_permissions')->constrained()->nullOnDelete();
            $table->foreignId('pilot_id')->nullable()->after('corporation_id')->constrained()->nullOnDelete();
            $table->string('discord_webhook_url')->nullable()->after('pilot_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('corporation_id');
            $table->dropConstrainedForeignId('pilot_id');
            $table->dropColumn(['role', 'alliance_permissions', 'discord_webhook_url']);
        });

        Schema::dropIfExists('recruitment_applications');
        Schema::dropIfExists('pilots');
        Schema::dropIfExists('corporations');
    }
};
