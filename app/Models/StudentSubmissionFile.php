<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudentSubmissionFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_submission_id',
        'filename',
        'file_ext',
        'file_display_name',
    ];

    public function studentSubmission(): BelongsTo
    {
        return $this->belongsTo(StudentSubmission::class);
    }
}
