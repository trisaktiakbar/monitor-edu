<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinishedContentByStudent extends Model
{
    use HasFactory;

    protected $fillable = ['student_id', 'content_entry_id'];
}
