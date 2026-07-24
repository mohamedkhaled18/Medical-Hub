<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Student;
use App\Models\Tutor;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Handle Login
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'البريد الإلكتروني غير صحيح.',
            'password.required' => 'كلمة المرور مطلوبة.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->filled('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            // Check if suspended
            if ($user->is_suspended) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return response()->json([
                    'success' => false,
                    'message' => 'تم إيقاف حسابك من قبل الإدارة.'
                ], 403);
            }

            // Check if Tutor is approved
            if ($user->isTutor()) {
                $tutor = $user->tutor;
                if ($tutor) {
                    if ($tutor->status === 'pending') {
                        Auth::logout();
                        $request->session()->invalidate();
                        $request->session()->regenerateToken();
                        return response()->json([
                            'success' => false,
                            'message' => 'حسابك قيد المراجعة حالياً من قبل الإدارة.'
                        ], 403);
                    } elseif ($tutor->status === 'rejected') {
                        Auth::logout();
                        $request->session()->invalidate();
                        $request->session()->regenerateToken();
                        return response()->json([
                            'success' => false,
                            'message' => 'تم رفض طلب انضمامك للمنصة.'
                        ], 403);
                    }
                }
            }

            $request->session()->regenerate();

            $redirectUrl = route('home');
            if ($user->isAdmin()) {
                $redirectUrl = route('admin-dashboard');
            } elseif ($user->isTutor()) {
                $redirectUrl = route('instructor-dashboard');
            } elseif ($user->isStudent()) {
                $redirectUrl = route('student-dashboard');
            }

            return response()->json([
                'success' => true,
                'redirect' => $redirectUrl,
                'message' => 'تم تسجيل الدخول بنجاح.'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'بيانات الاعتماد المدخلة غير صحيحة.'
        ], 401);
    }

    /**
     * Handle Registration
     */
    public function register(Request $request)
    {
        $rules = [
            'first_name' => 'required|string|max:255',
            'second_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone_number' => 'nullable|string|max:20',
            'role' => 'required|in:student,instructor',
            'password' => 'required|string|min:8',
        ];

        if ($request->role === 'instructor') {
            $rules['medical_specialization'] = 'required|string|max:255';
            $rules['personal_brief'] = 'required|string|min:10';
        }

        $messages = [
            'first_name.required' => 'الاسم الأول مطلوب.',
            'last_name.required' => 'الاسم الثالث مطلوب.',
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'البريد الإلكتروني غير صحيح.',
            'email.unique' => 'البريد الإلكتروني مستخدم بالفعل.',
            'role.required' => 'نوع الحساب مطلوب.',
            'password.required' => 'كلمة المرور مطلوبة.',
            'password.min' => 'يجب ألا تقل كلمة المرور عن 8 أحرف.',
            'medical_specialization.required' => 'التخصص الطبي مطلوب للمدربين.',
            'personal_brief.required' => 'النبذة التعريفية مطلوبة للمدربين.',
            'personal_brief.min' => 'النبذة التعريفية يجب ألا تقل عن 10 أحرف.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Create User
        $user = User::create([
            'first_name' => $request->first_name,
            'second_name' => $request->second_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
            'role' => $request->role === 'instructor' ? 'tutor' : 'student',
        ]);

        if ($request->role === 'student') {
            Student::create([
                'user_id' => $user->id
            ]);

            // Generate Simulated 6-digit OTP
            $otp = (string) rand(100000, 999999);
            session([
                'signup_otp' => $otp,
                'signup_user_id' => $user->id
            ]);

            return response()->json([
                'success' => true,
                'role' => 'student',
                'otp' => $otp, // Expose for testing
                'message' => 'تم تسجيل الحساب بنجاح. يرجى إدخال رمز التحقق المرسل لبريدك الإلكتروني.'
            ]);
        } else {
            Tutor::create([
                'user_id' => $user->id,
                'medical_specialization' => $request->medical_specialization,
                'personal_brief' => $request->personal_brief
            ]);

            return response()->json([
                'success' => true,
                'role' => 'tutor',
                'message' => 'تم تسجيل طلب الانضمام كمنشئ محتوى بنجاح وهو قيد المراجعة حالياً.'
            ]);
        }
    }

    /**
     * Verify OTP for Student Signup
     */
    public function verifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'otp' => 'required|string|size:6',
        ], [
            'otp.required' => 'كود التحقق مطلوب.',
            'otp.size' => 'كود التحقق يجب أن يكون مكون من 6 أرقام.'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $sessionOtp = session('signup_otp');
        $userId = session('signup_user_id');

        if ($sessionOtp && $sessionOtp === $request->otp && $userId) {
            $user = User::find($userId);
            if ($user) {
                $user->email_verified_at = now();
                $user->save();

                Auth::login($user);

                // Clear OTP session values
                session()->forget(['signup_otp', 'signup_user_id']);

                return response()->json([
                    'success' => true,
                    'redirect' => route('student-dashboard'),
                    'message' => 'تم تفعيل الحساب وتدوين الدخول بنجاح.'
                ]);
            }
        }

        return response()->json([
            'success' => false,
            'message' => 'كود التحقق غير صحيح أو انتهت صلاحيته.'
        ], 400);
    }

    /**
     * Resend OTP
     */
    public function resendOtp(Request $request)
    {
        $userId = session('signup_user_id');

        if ($userId) {
            $otp = (string) rand(100000, 999999);
            session(['signup_otp' => $otp]);

            return response()->json([
                'success' => true,
                'otp' => $otp,
                'message' => 'تم إعادة إرسال كود التحقق بنجاح.'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'جلسة التحقق غير صالحة. يرجى إعادة محاولة التسجيل.'
        ], 400);
    }

    /**
     * Handle Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
