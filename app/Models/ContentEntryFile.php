<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContentEntryFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'content_entry_id',
        'filename',
        'file_ext',
        'file_display_name',
    ];

    protected $with = ['contentEntry'];

    public function contentEntry(): BelongsTo
    {
        return $this->belongsTo(ContentEntry::class);
    }
}
