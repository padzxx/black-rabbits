<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('corporation_sync_runs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('initiated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status')->default('completed');
            $table->string('source')->default('esi_public');
            $table->unsignedInteger('characters_scanned')->default(0);
            $table->unsignedInteger('corporations_synced')->default(0);
            $table->unsignedInteger('pilots_linked')->default(0);
            $table->unsignedInteger('users_updated')->default(0);
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('corporation_sync_runs');
    }
};
