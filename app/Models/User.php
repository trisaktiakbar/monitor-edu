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
use Illuminate\Database\Eloquent\Relations\HasOne;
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
        'student_face_id',
        'first_name',
        'last_name',
        'username',
        'gender',
        'birth_place',
        'birth_date',
        'address',
        'email',
        'phone_number',
        'religion',
        'parent_name',
        'parent_job',
        'parent_phone_number',
        'nis',
        'nisn',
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

    public function studentSubmission(): HasMany
    {
        return $this->hasMany(StudentSubmission::class, 'student_id');
    }

    public function studentAttendance(): HasMany
    {
        return $this->hasMany(StudentAttendance::class, 'student_face_id', 'student_face_id');
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class, 'teacher_id');
    }

    public function latestStudentAccess(): HasMany
    {
        return $this->hasMany(LatestStudentAccess::class, 'student_id');
    }

    public function contentDiscussion(): HasMany
    {
        return $this->hasMany(ContentDiscussion::class, 'sent_by_id');
    }

    public function contentDiscussionReply(): HasMany
    {
        return $this->hasMany(ContentDiscussionReply::class, 'replied_by_id');
    }

    public function starredCourse(): HasMany
    {
        return $this->hasMany(LatestStudentAccess::class, 'starred_by_id');
    }

    public function studentActivityPoint(): HasOne
    {
        return $this->HasOne(StudentActivityPoint::class, 'student_id');
    }

    public function seenNotification(): HasMany
    {
        return $this->hasMany(SeenNotification::class, 'seen_by_id');
    }


    public function recentActivity(): HasMany
    {
        return $this->hasMany(RecentActivity::class, 'updated_by_id');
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
}
