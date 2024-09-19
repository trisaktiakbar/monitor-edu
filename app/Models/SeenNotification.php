<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SeenNotification extends Model
{
    use HasFactory;

    protected $fillable = ['seen_by_id', 'recent_activity_id'];

    protected $with = ['seenBy', 'recentActivity'];

    public function seenBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function recentActivity(): BelongsTo
    {
        return $this->belongsTo(RecentActivity::class);
    }
}
