<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('intel_operatives', function (Blueprint $table) {
            $table->foreignId('pilot_id')->nullable()->after('status')->constrained('pilots')->nullOnDelete();
            $table->string('spy_alt_name')->nullable()->after('pilot_id');
            $table->date('start_date')->nullable()->after('risk_level');
            $table->date('end_date')->nullable()->after('start_date');
            $table->text('mission_objective')->nullable()->after('end_date');
        });
    }

    public function down(): void
    {
        Schema::table('intel_operatives', function (Blueprint $table) {
            $table->dropConstrainedForeignId('pilot_id');
            $table->dropColumn(['spy_alt_name', 'start_date', 'end_date', 'mission_objective']);
        });
    }
};
