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
        Schema::create('student_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained(
                table: 'users',
                indexName: 'student_submissions_student_id'
            )->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('content_entry_id')->constrained(
                table: 'content_entries',
                indexName: 'student_submissions_content_entry_id'
            )->onUpdate('cascade')->onDelete('cascade');
            $table->string('submission_status')->nullable();
            $table->integer('score')->nullable();
            $table->timestamp('submission_time')->nullable();
            $table->text('submission_description')->nullable();
            $table->text('submission_feedback')->nullable();
            $table->timestamp('last_updated')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_submissions');
    }
};
