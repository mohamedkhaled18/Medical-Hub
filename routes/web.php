<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;

Route::get('/', fn() => view('home', ['title' => 'home']))->name('home');

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');

Route::get('/courses/{course_id}', [CourseController::class, 'show'])->name('courses.show');

Route::get('/contact', fn() => view('contact'))->name('contact');

Route::get('/login', fn() => view('login'))->name('login');

Route::get('/register', fn() => view('register'))->name('register');

Route::get('/admin-dashboard', fn() => view('admin-dashboard'))->name('admin-dashboard');

Route::get('/instructor-dashboard', fn() => view('instructor-dashboard'))->name('instructor-dashboard');
Route::get('/student-dashboard', fn() => view('student-dashboard'))->name('student-dashboard');
