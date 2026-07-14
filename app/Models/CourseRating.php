<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseRating extends Model
{
    protected $table = 'course_ratings';

    protected $fillable = [
        'student_id',
        'course_id',
        'rating',
        'review',
    ];

    /**
     * Get the student who rated the course.
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the course that was rated.
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
