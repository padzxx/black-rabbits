<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('intel_operatives', function (Blueprint $table) {
            $table->id();
            $table->string('codename');
            $table->string('role');
            $table->string('status')->default('active');
            $table->string('corporation_name')->nullable();
            $table->string('alliance_name')->nullable();
            $table->string('access_level')->nullable();
            $table->string('risk_level')->nullable();
            $table->foreignId('handler_id')->nullable()->constrained('intel_operatives')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('intel_operatives');
    }
};
