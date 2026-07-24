<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\User;
use App\Http\Resources\CourseResource;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        return view('courses.index', ['courses' => $this->apiIndex($request), 'title' => 'courses']);
    }


    // Returns JSON data (api route)
    public function apiIndex(Request $request)
    {
        $query = Course::where('status', 'نشط')->with('tutor.user');

        // Search Filter
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        // Specialty Filter
        if ($request->filled('specialty') && $request->get('specialty') !== 'الكل') {
            $query->where('specialization', $request->get('specialty'));
        }

        // Level Filter (accepts either 'المستوى' or 'level')
        $level = $request->get('المستوى') ?? $request->get('level');
        if ($level && $level !== 'جميع المستويات') {
            $query->where('level', $level);
        }

        // Price Filter
        $price = $request->get('السعر') ?? $request->get('price');
        if ($price === 'مجاني') {
            $query->where('price', 0);
        } elseif ($price === 'مدفوع') {
            $query->where('price', '>', 0);
        }

        // Rating Filter
        if ($request->filled('rating') && $request->get('rating') !== 'all') {
            $minRating = (float) $request->get('rating');
            $query->where(function ($q) use ($minRating) {
                $q->selectRaw('COALESCE(AVG(rating), 0)')
                    ->from('course_ratings')
                    ->whereColumn('course_ratings.course_id', 'courses.id');
            }, '>=', $minRating);
        }

        // Sorting
        $sort = $request->get('sort', 'default');
        if ($sort === 'rating') {
            $query->select('courses.*')
                ->selectSub(function ($q) {
                    $q->selectRaw('COALESCE(AVG(rating), 0)')
                        ->from('course_ratings')
                        ->whereColumn('course_ratings.course_id', 'courses.id');
                }, 'avg_rating')
                ->orderBy('avg_rating', 'desc');
        } elseif ($sort === 'price-asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'price-desc') {
            $query->orderBy('price', 'desc');
        } elseif ($sort === 'newest') {
            $query->orderBy('created_at', 'desc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        return CourseResource::collection($query->paginate(30));
    }

    public function show($course_id)
    {
        $course = Course::with(['tutor.user', 'lessons', 'ratings.student.user'])->find($course_id);
        if (is_null($course)) abort(404, 'الكورس غير موجود.');

        return view('courses.show', ['course' => $course, 'title' => 'course-detail']);
    }
}
