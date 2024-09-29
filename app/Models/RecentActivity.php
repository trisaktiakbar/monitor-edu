<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RecentActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'updated_by_id',
        'student_class_id',
        'course_id',
        'course_entry_id',
        'content_entry_id',
        'teacher_id',
        'student_id',
        'content_discussion_id',
        'content_discussion_reply_id',
        'action'
    ];

    protected $with = [
        'updatedBy',
        'studentClass',
        'course',
        'courseEntry',
        'contentEntry',
        'teacher',
        'student',
        'contentDiscussion',
        'contentDiscussionReply'
    ];

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function studentClass(): BelongsTo
    {
        return $this->belongsTo(StudentClass::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function courseEntry(): BelongsTo
    {
        return $this->belongsTo(CourseEntry::class);
    }

    public function contentEntry(): BelongsTo
    {
        return $this->belongsTo(ContentEntry::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function contentDiscussion(): BelongsTo
    {
        return $this->belongsTo(ContentDiscussion::class);
    }

    public function contentDiscussionReply(): BelongsTo
    {
        return $this->belongsTo(ContentDiscussionReply::class);
    }

    public function seenNotification(): HasMany
    {
        return $this->hasMany(SeenNotification::class, 'recent_activity_id');
    }
}
