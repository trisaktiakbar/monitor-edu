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
        Schema::create('completed_content_by_students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained(
                table: 'users',
                indexName: 'completed_content_by_students_student_id'
            )->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('content_entry_id')->constrained(
                table: 'content_entries',
                indexName: 'completed_content_by_students_content_entry_id'
            )->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('completed_content_by_students');
    }
};
