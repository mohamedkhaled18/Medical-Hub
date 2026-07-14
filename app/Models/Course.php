<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'tutor_id',
        'name',
        'description',
        'price',
        'level',
        'prerequisites',
        'specialization',
        'duration_hours',
        'status',
    ];

    /**
     * Get the tutor that teaches the course.
     */
    public function tutor()
    {
        return $this->belongsTo(Tutor::class);
    }

    /**
     * Get the lessons for the course.
     */
    public function lessons()
    {
        return $this->hasMany(Lesson::class)->orderBy('sort_order');
    }

    /**
     * Get the ratings/reviews for the course.
     */
    public function ratings()
    {
        return $this->hasMany(CourseRating::class);
    }

    /**
     * Get the students enrolled in the course.
     */
    public function enrolledStudents()
    {
        return $this->belongsToMany(Student::class, 'enrollments')
                    ->withPivot('progress')
                    ->withTimestamps();
    }

    /**
     * Get the students who have saved this course.
     */
    public function savedByStudents()
    {
        return $this->belongsToMany(Student::class, 'saved_courses')
                    ->withTimestamps();
    }

    /**
     * Helper to get the average rating of the course.
     */
    public function averageRating(): float
    {
        return (float) $this->ratings()->avg('rating') ?: 0.0;
    }
}
