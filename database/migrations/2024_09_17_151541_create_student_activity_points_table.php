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
        Schema::create('student_activity_points', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->nullable()->constrained(
                table: 'users',
                indexName: 'student_activity_points_student_id'
            )->onUpdate('cascade')->onDelete('cascade');
            $table->integer('points');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_activity_points');
    }
};
