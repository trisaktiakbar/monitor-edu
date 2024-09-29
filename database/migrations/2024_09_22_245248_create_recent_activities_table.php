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
        Schema::create('recent_activities', function (Blueprint $table) {
            $table->id();

            $table->foreignId('updated_by_id')->constrained(
                table: 'users',
                indexName: 'recent_activities_updated_by_id'
            )->onUpdate('cascade')->onDelete('cascade');

            $table->foreignId('student_class_id')->nullable()->constrained(
                table: 'student_classes',
                indexName: 'recent_activities_student_class_id'
            )->onUpdate('cascade')->onDelete('cascade');

            $table->foreignId('course_id')->nullable()->constrained(
                table: 'courses',
                indexName: 'recent_activities_course_id'
            )->onUpdate('cascade')->onDelete('cascade');

            $table->foreignId('course_entry_id')->nullable()->constrained(
                table: 'course_entries',
                indexName: 'recent_activities_course_entry_id'
            )->onUpdate('cascade')->onDelete('cascade');

            $table->foreignId('content_entry_id')->nullable()->constrained(
                table: 'content_entries',
                indexName: 'recent_activities_content_entry_id'
            )->onUpdate('cascade')->onDelete('cascade');

            $table->foreignId('teacher_id')->nullable()->constrained(
                table: 'users',
                indexName: 'recent_activities_teacher_id'
            )->onUpdate('cascade')->onDelete('cascade');

            $table->foreignId('student_id')->nullable()->constrained(
                table: 'users',
                indexName: 'recent_activities_student_id'
            )->onUpdate('cascade')->onDelete('cascade');

            $table->foreignId('content_discussion_id')->nullable()->constrained(
                table: 'content_discussions',
                indexName: 'recent_activities_content_discussion_id'
            )->onUpdate('cascade')->onDelete('cascade');

            $table->foreignId('content_discussion_reply_id')->nullable()->constrained(
                table: 'content_discussion_replies',
                indexName: 'recent_activities_content_discussion_reply_id'
            )->onUpdate('cascade')->onDelete('cascade');

            $table->string('action');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recent_activities');
    }
};
