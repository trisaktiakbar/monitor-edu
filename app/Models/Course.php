<?php

namespace App\Models;

use App\Models\User;
use App\Models\CourseEntry;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Course extends Model
{
    use HasFactory;
    use Sluggable;

    protected $fillable = [
        'student_class_id',
        'title',
        'slug',
        'teacher_id',
        'description',
        'academic_year',
        'cover_image',
    ];

    protected $with = ['teacher', 'studentClass'];

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function studentClass(): BelongsTo
    {
        return $this->belongsTo(StudentClass::class);
    }

    public function recentActivity(): HasMany
    {
        return $this->hasMany(RecentActivity::class, 'course_id');
    }

    public function courseEntry(): HasMany
    {
        return $this->hasMany(CourseEntry::class, 'course_id');
    }

    public function starredCourse(): HasMany
    {
        return $this->hasMany(CourseEntry::class, 'course_id');
    }

    public function latestStudentAccess(): HasMany
    {
        return $this->hasMany(LatestStudentAccess::class, 'course_id');
    }

    public function courseDayTime(): HasMany
    {
        return $this->hasMany(CourseDayTime::class, 'course_id');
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
