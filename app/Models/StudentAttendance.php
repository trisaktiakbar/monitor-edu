<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudentAttendance extends Model
{
    use HasFactory;

    protected $with = ['student'];

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_face_id', 'student_face_id');
    }
}
