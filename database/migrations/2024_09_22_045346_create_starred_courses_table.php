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
        Schema::create('starred_courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('starred_by_id')->constrained(
                table: 'users',
                indexName: 'starred_courses_starred_by_id'
            )->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('course_id')->constrained(
                table: 'courses',
                indexName: 'starred_courses_course_id'
            )->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('starred_courses');
    }
};
