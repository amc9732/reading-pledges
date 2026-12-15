<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reading_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->date('read_on');
            $table->unsignedSmallInteger('minutes');
            $table->string('note')->nullable();
            $table->timestamps();

            $table->index(['student_id', 'read_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reading_logs');
    }
};
