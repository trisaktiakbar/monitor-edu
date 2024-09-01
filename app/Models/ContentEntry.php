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
        'file',
        'file_ext',
        'file_display_name',
    ];

    protected $with = [
        'courseEntry'
    ];

    public function courseEntry(): BelongsTo
    {
        return $this->belongsTo(CourseEntry::class);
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
