<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudentSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'content_entry_id',
        'submission_status',
        'score',
        'submission_time',
        'submission_description',
        'submission_feedback',
        'last_updated',
    ];

    protected $with = ['contentEntry', 'student'];

    public function contentEntry(): BelongsTo
    {
        return $this->belongsTo(ContentEntry::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function studentSubmissionFile(): HasMany
    {
        return $this->hasMany(StudentSubmissionFile::class, 'student_submission_id');
    }
}
