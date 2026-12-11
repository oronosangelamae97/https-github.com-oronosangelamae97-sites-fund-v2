<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'academic_year_id',
        'school_id',
        'last_name',
        'first_name',
        'middle_name',
        'extension',
        'course_id',
        'year_level',
        'section',
        'full_name',
        'course_year_section',
        'email',
        'status',
        'is_retained',
    ];

    protected $casts = [
        'is_retained' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    
    public function payments()
    {
        return $this->hasMany(Payment::class, 'student_id');
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }
}