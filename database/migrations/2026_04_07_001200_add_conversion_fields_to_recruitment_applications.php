<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('recruitment_applications', function (Blueprint $table) {
            $table->foreignId('converted_pilot_id')->nullable()->after('status')->constrained('pilots')->nullOnDelete();
            $table->timestamp('converted_at')->nullable()->after('converted_pilot_id');
        });
    }

    public function down(): void
    {
        Schema::table('recruitment_applications', function (Blueprint $table) {
            $table->dropConstrainedForeignId('converted_pilot_id');
            $table->dropColumn('converted_at');
        });
    }
};
