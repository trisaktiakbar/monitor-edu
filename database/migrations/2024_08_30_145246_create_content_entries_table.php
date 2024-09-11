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
        Schema::create('content_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_entry_id')->constrained(
                table: 'course_entries',
                indexName: 'content_entries_course_entry_id'
            )->onUpdate('cascade')->onDelete('cascade');
            $table->string("title");
            $table->string("slug")->unique();
            $table->text("description")->nullable();
            $table->boolean("enable_submission");
            $table->timestamp("deadline")->nullable();
            $table->string("file")->nullable();
            $table->string("file_ext")->nullable();
            $table->string("file_display_name")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('content_entries');
    }
};
