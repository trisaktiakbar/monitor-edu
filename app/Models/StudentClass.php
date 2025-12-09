<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudentClass extends Model
{

    use HasFactory;
    use Sluggable;

    protected $fillable = [
        'class_name',
        'description',
        'slug'
    ];

    public function course(): HasMany
    {
        return $this->hasMany(Course::class, 'student_class_id');
    }

    public function student(): HasMany
    {
        return $this->hasMany(User::class, 'student_class_id');
    }

    public function studentSubmission(): HasMany
    {
        return $this->hasMany(StudentSubmission::class, 'student_class_id');
    }

    public function recentActivity(): HasMany
    {
        return $this->hasMany(RecentActivity::class, 'student_class_id');
    }

    public function cctv(): HasMany
    {
        return $this->hasMany(Cctv::class, 'student_class_id');
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'class_name'
            ]
        ];
    }
}
