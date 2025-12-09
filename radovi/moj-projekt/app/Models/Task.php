<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title_hr',
        'title_en',
        'description',
        'study_type',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'task_student');
    }

    public function acceptedStudent()
    {
        return $this->belongsTo(User::class, 'accepted_student_id');
    }

}
