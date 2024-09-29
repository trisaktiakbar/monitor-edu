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
        Schema::create('content_discussion_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('replied_by_id')->constrained(
                table: 'users',
                indexName: 'content_discussion_replies_replied_by_id'
            )->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('content_discussion_id')->constrained(
                table: 'content_discussions',
                indexName: 'content_discussion_replies_content_discussion_id'
            )->onUpdate('cascade')->onDelete('cascade');
            $table->text('discussion_reply_text');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('content_discussion_replies');
    }
};
