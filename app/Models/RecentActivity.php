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
        'action'
    ];

    protected $with = ['updatedBy', 'studentClass', 'course', 'courseEntry', 'contentEntry'];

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

    public function seenNotification(): HasMany
    {
        return $this->hasMany(SeenNotification::class, 'recent_activity_id');
    }
}
