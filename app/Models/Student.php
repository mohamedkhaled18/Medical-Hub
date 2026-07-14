<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'user_id',
    ];

    /**
     * Get the user that owns the student profile.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the enrollments for the student.
     */
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    /**
     * Get the courses that the student is enrolled in.
     */
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'enrollments')
                    ->withPivot('progress')
                    ->withTimestamps();
    }

    /**
     * Get the ratings/reviews left by the student.
     */
    public function ratings()
    {
        return $this->hasMany(CourseRating::class);
    }

    /**
     * Get the courses that the student has saved/wishlisted.
     */
    public function savedCourses()
    {
        return $this->belongsToMany(Course::class, 'saved_courses')
                    ->withTimestamps();
    }
}
