<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StudentClass extends Model
{
    protected $fillable = ['class_name', 'description'];

    public function course(): HasMany
    {
        return $this->hasMany(Course::class, 'student_class_id');
    }

    public function user(): HasMany
    {
        return $this->hasMany(User::class, 'student_class_id');
    }

    use HasFactory;
}
