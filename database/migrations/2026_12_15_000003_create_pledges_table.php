<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pledges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sponsor_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('cents_per_minute');
            $table->unsignedInteger('max_cents')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'sponsor_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pledges');
    }
};
