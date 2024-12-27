<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContentEntry extends Model
{
    use HasFactory;
    use Sluggable;

    protected $fillable = [
        'title',
        'slug',
        'course_entry_id',
        'description',
        'enable_submission',
        'deadline',
    ];

    protected $with = [
        'courseEntry'
    ];

    public function courseEntry(): BelongsTo
    {
        return $this->belongsTo(CourseEntry::class);
    }

    public function recentActivity(): HasMany
    {
        return $this->hasMany(RecentActivity::class, 'content_entry_id');
    }

    public function studentSubmission(): HasMany
    {
        return $this->hasMany(StudentSubmission::class, 'content_entry_id');
    }

    public function contentDiscussion(): HasMany
    {
        return $this->hasMany(ContentDiscussion::class, 'content_entry_id');
    }

    public function completedContentByStudent(): HasMany
    {
        return $this->hasMany(CompletedContentByStudent::class, 'content_entry_id');
    }

    public function contentEntryFile(): HasMany
    {
        return $this->HasMany(ContentEntryFile::class, 'content_entry_id');
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }
}
