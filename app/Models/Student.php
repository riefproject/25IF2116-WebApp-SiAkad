<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $primaryKey = 'student_id';

    protected $fillable = [
        'student_id',
        'entry_year',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'student_id', 'id');
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'takes', 'student_id', 'course_id')->withPivot('enroll_date');
    }

    public function takes()
    {
        return $this->hasMany(Take::class, 'student_id', 'student_id');
    }
}