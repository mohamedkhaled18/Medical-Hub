<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;

class CourseController extends Controller
{
    public function index()
    {
        // Get from database
        // $courses = Course::all();
        $courses = [
            [
                "name" => "anatomy"
            ],
            [
                "name" => "psychology"
            ]
        ];

        return view('courses.index', ['courses' => $courses, 'title' => 'courses']);
    }

    public function show($course_id)
    {
        // $course = Course::find($course_id);

        // if (is_null($course))
        // {
        //     return 'Not Found';
        // }
        // return view('courses.show', ['course' => $course]);
        return view('courses.show', ['title' => 'course-detail']);
    }
}
