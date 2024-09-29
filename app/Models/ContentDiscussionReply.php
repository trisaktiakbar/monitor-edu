<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContentDiscussionReply extends Model
{
    use HasFactory;

    protected $fillable = ['replied_by_id', 'content_discussion_id', 'discussion_reply_text'];

    protected $with = ['repliedBy', 'contentDiscussion'];

    public function repliedBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function contentDiscussion(): BelongsTo
    {
        return $this->belongsTo(ContentDiscussion::class);
    }

    public function recentActivity(): HasMany
    {
        return $this->hasMany(RecentActivity::class, 'content_discussion_reply_id');
    }
}
