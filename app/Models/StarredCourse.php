<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StarredCourse extends Model
{
    use HasFactory;

    protected $fillable = ['starred_by_id', 'course_id'];

    protected $with = ['course', 'starredBy'];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function starredBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
