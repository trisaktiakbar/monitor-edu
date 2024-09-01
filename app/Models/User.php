<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Models\Course;
use App\Models\RecentActivity;
use App\Models\RegisteredStudent;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'student_class_id',
        'first_name',
        'last_name',
        'username',
        'gender',
        'birth_place',
        'birth_date',
        'address',
        'email',
        'phone_number',
        'nis',
        'nip',
        'password',
        'role',
        'photo',
        'last_seen',
    ];

    protected $with = ['studentClass'];

    public function studentClass(): BelongsTo
    {
        return $this->belongsTo(StudentClass::class);
    }


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        // 'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            // 'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function registeredStudent(): HasMany
    {
        return $this->hasMany(RegisteredStudent::class, 'student_id');
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class, 'teacher_id');
    }

    public function latestStudentAccesses(): HasMany
    {
        return $this->hasMany(Course::class, 'student_id');
    }

    public function recentActivities(): HasMany
    {
        return $this->hasMany(RecentActivity::class, 'updated_by_id');
    }
}
