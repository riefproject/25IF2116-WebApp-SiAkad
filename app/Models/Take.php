<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Take extends Model
{
    use HasFactory;

    protected $table = 'takes';

    protected $primaryKey = ['student_id', 'course_id'];

    public $incrementing = false;

    protected $fillable = [
        'student_id',
        'course_id',
        'enroll_date',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id', 'student_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id', 'course_id');
    }
}