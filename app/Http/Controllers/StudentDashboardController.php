<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class StudentDashboardController extends Controller
{
    /**
     * Get Student Dashboard statistics and course lists
     */
    public function index()
    {
        $user = Auth::user();
        $student = $user->student;

        if (!$student) {
            $student = \App\Models\Student::create(['user_id' => $user->id]);
        }

        // Stats
        $enrolledCount = $student->courses()->count();
        $completedCount = $student->courses()->wherePivot('progress', 100)->count();
        
        $avgProgress = (int) ($student->enrollments()->avg('progress') ?: 0);

        // Enrolled courses list
        $enrolledCourses = $student->courses()
            ->with('tutor.user')
            ->get()
            ->map(function($course) {
                return [
                    'id' => $course->id,
                    'name' => $course->name,
                    'specialization' => $course->specialization,
                    'level' => $course->level,
                    'price' => (float) $course->price,
                    'progress' => (int) $course->pivot->progress,
                    'tutor_name' => $course->tutor ? ($course->tutor->user->first_name . ' ' . $course->tutor->user->last_name) : 'مدرس غير معروف',
                ];
            });

        // Saved courses list
        $savedCourses = $student->savedCourses()
            ->with('tutor.user')
            ->get()
            ->map(function($course) {
                return [
                    'id' => $course->id,
                    'name' => $course->name,
                    'specialization' => $course->specialization,
                    'level' => $course->level,
                    'price' => (float) $course->price,
                    'tutor_name' => $course->tutor ? ($course->tutor->user->first_name . ' ' . $course->tutor->user->last_name) : 'مدرس غير معروف',
                ];
            });

        // Dynamic activities log in Arabic
        $activities = [];

        // 1. Enrollment activities
        $enrollments = $student->enrollments()->with('course')->orderBy('created_at', 'desc')->take(5)->get();
        foreach ($enrollments as $e) {
            if ($e->course) {
                $activities[] = [
                    'text' => 'تم تسجيلك في كورس "' . $e->course->name . '"',
                    'date' => $e->created_at->diffForHumans(),
                    'timestamp' => $e->created_at->timestamp,
                    'icon' => 'play'
                ];
                if ($e->progress == 100) {
                    $activities[] = [
                        'text' => 'أكملت كورس "' . $e->course->name . '" بنجاح! 🎉',
                        'date' => $e->updated_at->diffForHumans(),
                        'timestamp' => $e->updated_at->timestamp,
                        'icon' => 'check'
                    ];
                }
            }
        }

        // 2. Saved course activities
        $savedLog = $student->savedCourses()->orderBy('saved_courses.created_at', 'desc')->take(5)->get();
        foreach ($savedLog as $sc) {
            $activities[] = [
                'text' => 'قمت بحفظ كورس "' . $sc->name . '" في المفضلة',
                'date' => $sc->pivot->created_at ? $sc->pivot->created_at->diffForHumans() : 'منذ فترة',
                'timestamp' => $sc->pivot->created_at ? $sc->pivot->created_at->timestamp : 0,
                'icon' => 'heart'
            ];
        }

        // Sort activities by timestamp desc
        usort($activities, function($a, $b) {
            return $b['timestamp'] - $a['timestamp'];
        });
        $activities = array_slice($activities, 0, 5);

        // Dynamic notifications in Arabic
        $notifications = [
            [
                'id' => 1,
                'text' => 'أهلاً بك في منصة ميديكل هاب! نتمنى لك رحلة تعليمية موفقة.',
                'date' => 'الآن',
                'unread' => true
            ]
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'stats' => [
                    'enrolled_count' => $enrolledCount,
                    'completed_count' => $completedCount,
                    'avg_progress' => $avgProgress,
                ],
                'enrolled_courses' => $enrolledCourses,
                'saved_courses' => $savedCourses,
                'activities' => $activities,
                'notifications' => $notifications,
            ]
        ]);
    }

    /**
     * Update Student Profile
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'second_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone_number' => 'nullable|string|max:20',
        ], [
            'first_name.required' => 'الاسم الأول مطلوب.',
            'last_name.required' => 'الاسم الأخير مطلوب.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user->update([
            'first_name' => $request->first_name,
            'second_name' => $request->second_name,
            'last_name' => $request->last_name,
            'phone_number' => $request->phone_number,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث الملف الشخصي بنجاح.'
        ]);
    }

    /**
     * Update Student Password
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|different:current_password',
            'confirm_password' => 'required|string|same:new_password',
        ], [
            'current_password.required' => 'كلمة المرور الحالية مطلوبة.',
            'new_password.required' => 'كلمة المرور الجديدة مطلوبة.',
            'new_password.min' => 'يجب ألا تقل كلمة المرور الجديدة عن 8 أحرف.',
            'new_password.different' => 'يجب أن تختلف كلمة المرور الجديدة عن الحالية.',
            'confirm_password.same' => 'تأكيد كلمة المرور غير متطابق.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'كلمة المرور الحالية غير صحيحة.'
            ], 400);
        }

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم تغيير كلمة المرور بنجاح.'
        ]);
    }
}
