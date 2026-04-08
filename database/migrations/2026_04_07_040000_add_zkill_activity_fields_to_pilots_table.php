<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pilots', function (Blueprint $table) {
            $table->string('zkill_last_activity_type', 16)->nullable()->after('is_director');
            $table->timestamp('zkill_last_activity_at')->nullable()->after('zkill_last_activity_type');
            $table->timestamp('zkill_last_kill_at')->nullable()->after('zkill_last_activity_at');
            $table->timestamp('zkill_last_loss_at')->nullable()->after('zkill_last_kill_at');
            $table->unsignedBigInteger('zkill_last_activity_killmail_id')->nullable()->after('zkill_last_loss_at');
            $table->string('zkill_last_activity_hash')->nullable()->after('zkill_last_activity_killmail_id');
            $table->json('zkill_hourly_kills')->nullable()->after('zkill_last_activity_hash');
            $table->timestamp('zkill_activity_synced_at')->nullable()->after('zkill_hourly_kills');
        });
    }

    public function down(): void
    {
        Schema::table('pilots', function (Blueprint $table) {
            $table->dropColumn([
                'zkill_last_activity_type',
                'zkill_last_activity_at',
                'zkill_last_kill_at',
                'zkill_last_loss_at',
                'zkill_last_activity_killmail_id',
                'zkill_last_activity_hash',
                'zkill_hourly_kills',
                'zkill_activity_synced_at',
            ]);
        });
    }
};
