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
        Schema::create('course_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained(
                table: 'courses',
                indexName: 'course_entries_course_id'
            )->onUpdate('cascade')->onDelete('cascade');
            $table->string('slug');
            $table->string('title');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_entries');
    }
};
