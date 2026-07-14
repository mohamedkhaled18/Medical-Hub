<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class Enrollment extends Pivot
{
    protected $table = 'enrollments';

    protected $fillable = [
        'student_id',
        'course_id',
        'progress',
    ];

    /**
     * Get the student who is enrolled.
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the course of the enrollment.
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
