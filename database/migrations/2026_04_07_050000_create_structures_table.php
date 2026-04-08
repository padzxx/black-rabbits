<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('structures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('corporation_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->unsignedBigInteger('eve_structure_id')->nullable()->unique();
            $table->string('structure_type')->nullable();
            $table->string('system_name')->nullable();
            $table->string('region_name')->nullable();
            $table->timestamp('fuel_expires_at')->nullable();
            $table->timestamp('next_timer_at')->nullable();
            $table->string('timer_type')->nullable();
            $table->string('status')->default('online');
            $table->text('notes')->nullable();
            $table->timestamp('last_fuel_alert_at')->nullable();
            $table->timestamp('last_timer_alert_at')->nullable();
            $table->timestamps();

            $table->index(['corporation_id', 'status']);
            $table->index('fuel_expires_at');
            $table->index('next_timer_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('structures');
    }
};
