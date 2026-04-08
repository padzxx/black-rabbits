<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('intel_operatives', function (Blueprint $table) {
            $table->unsignedBigInteger('spy_alt_character_id')->nullable()->after('spy_alt_name');
        });
    }

    public function down(): void
    {
        Schema::table('intel_operatives', function (Blueprint $table) {
            $table->dropColumn('spy_alt_character_id');
        });
    }
};
