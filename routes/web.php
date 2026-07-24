<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AuthController;

Route::get('/', fn() => view('home', ['title' => 'home']))->name('home');

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course_id}', [CourseController::class, 'show'])->name('courses.show');
Route::get('/contact', fn() => view('contact'))->name('contact');

// Guest Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', fn() => view('login'))->name('login');
    Route::get('/register', fn() => view('register'))->name('register');
    
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);
    Route::post('/resend-otp', [AuthController::class, 'resendOtp']);
});

// Logout Route
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::get('/admin-dashboard', function() {
        if (!auth()->user()->isAdmin()) abort(403, 'غير مصرح لك بدخول هذه الصفحة.');
        return view('admin-dashboard');
    })->name('admin-dashboard');

    Route::get('/instructor-dashboard', function() {
        if (!auth()->user()->isTutor()) abort(403, 'غير مصرح لك بدخول هذه الصفحة.');
        return view('instructor-dashboard');
    })->name('instructor-dashboard');

    Route::get('/student-dashboard', function() {
        if (!auth()->user()->isStudent()) abort(403, 'غير مصرح لك بدخول هذه الصفحة.');
        return view('student-dashboard');
    })->name('student-dashboard');

    // Save/Wishlist toggle for courses
    Route::post('/courses/{course_id}/save', [CourseController::class, 'save'])->name('courses.save');
});

