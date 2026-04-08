<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('structure_access_sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('corporation_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedBigInteger('eve_character_id');
            $table->string('eve_character_name');
            $table->unsignedBigInteger('eve_corporation_id')->nullable();
            $table->string('eve_corporation_name')->nullable();
            $table->unsignedBigInteger('eve_alliance_id')->nullable();
            $table->string('eve_alliance_name')->nullable();
            $table->text('access_token')->nullable();
            $table->text('refresh_token')->nullable();
            $table->timestamp('token_expires_at')->nullable();
            $table->json('permissions')->nullable();
            $table->timestamp('authorized_at')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['user_id', 'eve_character_id']);
            $table->index(['user_id', 'authorized_at']);
        });

        Schema::table('structures', function (Blueprint $table) {
            $table->foreignId('structure_access_source_id')->nullable()->after('corporation_id')->constrained('structure_access_sources')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('structures', function (Blueprint $table) {
            $table->dropConstrainedForeignId('structure_access_source_id');
        });

        Schema::dropIfExists('structure_access_sources');
    }
};
