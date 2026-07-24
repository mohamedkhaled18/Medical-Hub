<?php
// app/Http/Controllers/Auth/LoginController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login', ['title' => 'تسجيل الدخول']);
    }

    /**
     * Handle login request.
     */
    public function login(Request $request)
    {
        // Validate input
        $request->validate([
            'email' => 'required|email|max:255',
            'password' => 'required|min:8',
            'remember' => 'nullable|boolean'
        ]);

        // Attempt login
        $credentials = $request->only('email', 'password');
        $remember = $request->filled('remember');

        if (Auth::attempt($credentials, $remember)) {
            // Regenerate session to prevent fixation
            $request->session()->regenerate();

            // Store user role in session
            Session::put('user_role', Auth::user()->role);

            // Redirect based on role
            return $this->redirectBasedOnRole();
        }

        // If login fails
        return back()->withErrors([
            'email' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.',
        ])->onlyInput('email', 'remember');
    }

    /**
     * Redirect user based on role.
     */
    protected function redirectBasedOnRole()
    {
        $user = Auth::user();
        
        switch ($user->role) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'tutor':
                return redirect()->route('tutor.dashboard');
            case 'student':
            default:
                // Store student info in session
                if ($user->student) {
                    Session::put('student_id', $user->student->id);
                }
                return redirect()->route('home')->with('success', 'تم تسجيل الدخول بنجاح');
        }
    }

    /**
     * Handle logout request.
     */
    public function logout(Request $request)
    {
        // Clear session
        Session::flush();
        
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login')->with('success', 'تم تسجيل الخروج بنجاح');
    }

    /**
     * Show the registration form.
     */
    public function showRegistrationForm()
    {
        return view('auth.register', ['title' => 'إنشاء حساب']);
    }

    /**
     * Handle registration request.
     */
    public function register(Request $request)
    {
        // Validate input
        $request->validate([
            'first_name' => 'required|string|max:100',
            'second_name' => 'nullable|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email|max:255',
            'phone_number' => 'nullable|string|max:20',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:student,tutor',
            'terms' => 'required|accepted'
        ]);

        // Create user
        $user = User::create([
            'first_name' => $request->first_name,
            'second_name' => $request->second_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
            'role' => $request->role
        ]);

        // Create student or tutor profile
        if ($request->role === 'student') {
            $user->student()->create([]);
        } elseif ($request->role === 'tutor') {
            $request->validate([
                'medical_specialization' => 'required|string|max:255',
                'personal_brief' => 'required|string|max:500'
            ]);
            
            $user->tutor()->create([
                'medical_specialization' => $request->medical_specialization,
                'personal_brief' => $request->personal_brief
            ]);
        }

        // Log the user in
        Auth::login($user);
        
        // Store role in session
        Session::put('user_role', $user->role);

        // Redirect based on role
        return $this->redirectBasedOnRole();
    }

    /**
     * Show forgot password form.
     */
    public function showForgotForm()
    {
        return view('auth.forgot-password', ['title' => 'استعادة كلمة المرور']);
    }

    /**
     * Handle forgot password request.
     */
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        // Here you would send the password reset email
        // For now, just return success message
        
        return back()->with('success', 'تم إرسال رابط استعادة كلمة المرور إلى بريدك الإلكتروني');
    }
}