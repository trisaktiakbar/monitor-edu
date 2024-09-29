<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ContentDiscussion extends Model
{
    use HasFactory;

    protected $fillable = ['content_entry_id', 'sent_by_id', 'discussion_subject', 'discussion_text'];

    protected $with = ['sentBy', 'contentEntry'];

    public function sentBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function contentEntry(): BelongsTo
    {
        return $this->belongsTo(ContentEntry::class);
    }

    public function contentDiscussionReply(): HasMany
    {
        return $this->hasMany(ContentDiscussionReply::class, 'content_discussion_id');
    }

    public function recentActivity(): HasMany
    {
        return $this->hasMany(RecentActivity::class, 'content_discussion_id');
    }
}
