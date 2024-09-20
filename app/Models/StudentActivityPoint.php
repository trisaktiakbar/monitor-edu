<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudentActivityPoint extends Model
{
    use HasFactory;

    protected $fillable = ['points', 'student_id'];

    protected $with = ['student'];

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
