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
        Schema::create('seen_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seen_by_id')->constrained(
                table: 'users',
                indexName: 'seen_notifications_seen_by_id'
            )->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('recent_activity_id')->constrained(
                table: 'recent_activities',
                indexName: 'seen_notifications_recent_activity_id'
            )->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seen_notifications');
    }
};
