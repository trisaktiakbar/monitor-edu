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
        Schema::create('content_discussions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sent_by_id')->constrained(
                table: 'users',
                indexName: 'content_discussion_sent_by_id'
            )->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('content_entry_id')->constrained(
                table: 'content_entries',
                indexName: 'content_discussion_content_entry_id'
            )->onUpdate('cascade')->onDelete('cascade');
            $table->string('discussion_subject');
            $table->text('discussion_text');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('content_discussions');
    }
};
