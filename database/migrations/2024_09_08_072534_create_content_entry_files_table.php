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
        Schema::create('content_entry_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('content_entry_id')->constrained(
                table: 'content_entries',
                indexName: 'content_entry_files_content_entry_id'
            )->onUpdate('cascade')->onDelete('cascade');
            $table->string('filename');
            $table->string('file_ext');
            $table->string('file_display_name');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('content_entry_files');
    }
};
