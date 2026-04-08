<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctrines', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('hull');
            $table->string('role')->nullable();
            $table->string('category')->nullable();
            $table->string('approval_state')->default('draft');
            $table->string('version')->nullable();
            $table->longText('fit_text');
            $table->text('required_skills')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctrines');
    }
};
