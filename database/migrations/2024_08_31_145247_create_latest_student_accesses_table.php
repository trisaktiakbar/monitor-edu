<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('latest_student_accesses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained(
                table: 'users',
                indexName: 'latest_student_accesses_student_id'
            )->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('course_id')->constrained(
                table: 'courses',
                indexName: 'latest_student_accesses_course_id'
            )->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('latest_student_accesses');
    }
};
