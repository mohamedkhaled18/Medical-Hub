/**
 * Authentication and Registration Frontend Handlers
 */

// Helper to get CSRF token
function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
}

// Toggle password visibility
function setupPasswordToggles() {
    const toggleLoginPw = document.getElementById('toggleLoginPw');
    if (toggleLoginPw) {
        toggleLoginPw.addEventListener('click', function() {
            const input = document.getElementById('login-password');
            const showIcon = this.querySelector('.eye-show');
            const hideIcon = this.querySelector('.eye-hide');
            if (input.type === 'password') {
                input.type = 'text';
                showIcon.style.display = 'none';
                hideIcon.style.display = 'block';
            } else {
                input.type = 'password';
                showIcon.style.display = 'block';
                hideIcon.style.display = 'none';
            }
        });
    }

    const toggleRegPw = document.getElementById('toggleRegPw');
    if (toggleRegPw) {
        toggleRegPw.addEventListener('click', function() {
            const input = document.getElementById('reg-password');
            const showIcon = this.querySelector('.eye-show');
            const hideIcon = this.querySelector('.eye-hide');
            if (input.type === 'password') {
                input.type = 'text';
                showIcon.style.display = 'none';
                hideIcon.style.display = 'block';
            } else {
                input.type = 'password';
                showIcon.style.display = 'block';
                hideIcon.style.display = 'none';
            }
        });
    }

    const toggleConfirmPw = document.getElementById('toggleConfirmPw');
    if (toggleConfirmPw) {
        toggleConfirmPw.addEventListener('click', function() {
            const input = document.getElementById('reg-confirm');
            const showIcon = this.querySelector('.eye-show');
            const hideIcon = this.querySelector('.eye-hide');
            if (input.type === 'password') {
                input.type = 'text';
                showIcon.style.display = 'none';
                hideIcon.style.display = 'block';
            } else {
                input.type = 'password';
                showIcon.style.display = 'block';
                hideIcon.style.display = 'none';
            }
        });
    }
}

// Setup Password strength checker
function setupPasswordStrength() {
    const pwInput = document.getElementById('reg-password');
    const strengthDiv = document.getElementById('pwStrength');
    const pwLabel = document.getElementById('pwLabel');
    const ruleLen = document.getElementById('rule-len');
    const ruleUpper = document.getElementById('rule-upper');
    const ruleLetter = document.getElementById('rule-letter');

    if (!pwInput) return;

    pwInput.addEventListener('input', function() {
        const val = this.value;
        if (!val) {
            strengthDiv.style.display = 'none';
            return;
        }
        strengthDiv.style.display = 'block';

        // Check Rules
        const lenValid = val.length >= 8; // standard Laravel 8+ is fine
        const upperValid = /[A-Z]/.test(val);
        const specialValid = /[^A-Za-z0-9]/.test(val);

        // Update rule styles
        updateRuleUI(ruleLen, lenValid);
        updateRuleUI(ruleUpper, upperValid);
        updateRuleUI(ruleLetter, specialValid);

        // Calculate strength score
        let score = 0;
        if (lenValid) score++;
        if (upperValid) score++;
        if (specialValid) score++;
        if (val.length > 10) score++;

        // Update bars
        const bars = ['pwBar1', 'pwBar2', 'pwBar3', 'pwBar4'];
        bars.forEach((barId, index) => {
            const bar = document.getElementById(barId);
            if (index < score) {
                if (score <= 1) {
                    bar.style.background = '#EF4444'; // Weak
                } else if (score <= 3) {
                    bar.style.background = '#F59E0B'; // Medium
                } else {
                    bar.style.background = '#10B981'; // Strong
                }
            } else {
                bar.style.background = 'var(--color-border)';
            }
        });

        // Label translation
        if (score <= 1) {
            pwLabel.textContent = 'ضعيفة';
            pwLabel.style.color = '#EF4444';
        } else if (score <= 3) {
            pwLabel.textContent = 'متوسطة';
            pwLabel.style.color = '#F59E0B';
        } else {
            pwLabel.textContent = 'قوية جداً';
            pwLabel.style.color = '#10B981';
        }
    });
}

function updateRuleUI(elem, isValid) {
    if (!elem) return;
    const dot = elem.querySelector('.rule-dot');
    if (isValid) {
        elem.classList.add('valid');
        if (dot) dot.style.background = '#10B981';
    } else {
        elem.classList.remove('valid');
        if (dot) dot.style.background = 'var(--color-text-muted)';
    }
}

// Setup Role toggle and toggle instructor fields visibility
function setupRoleToggle() {
    const roleStudent = document.getElementById('role-student');
    const roleInstructor = document.getElementById('role-instructor');
    const instructorFields = document.getElementById('instructor-fields');

    if (roleStudent && roleInstructor && instructorFields) {
        const toggleFields = () => {
            if (roleInstructor.checked) {
                instructorFields.style.display = 'flex';
            } else {
                instructorFields.style.display = 'none';
            }
        };

        roleStudent.addEventListener('change', toggleFields);
        roleInstructor.addEventListener('change', toggleFields);
    }
}

// Initialise Login Page Javascript
window.initLoginPage = function() {
    setupPasswordToggles();

    const loginBtn = document.getElementById('loginBtn');
    const loginError = document.getElementById('login-error');
    const loginSuccess = document.getElementById('login-success');
    const loginForm = document.getElementById('loginForm');

    if (loginBtn) {
        loginBtn.addEventListener('click', async function(e) {
            e.preventDefault();
            
            // Clear previous alerts
            loginError.style.display = 'none';
            loginError.textContent = '';
            loginSuccess.style.display = 'none';
            loginSuccess.textContent = '';

            const email = document.getElementById('login-email').value.trim();
            const password = document.getElementById('login-password').value;

            if (!email || !password) {
                loginError.textContent = 'يرجى ملء جميع الحقول المطلوبة.';
                loginError.style.display = 'block';
                return;
            }

            // Show spinner
            const textSpan = loginBtn.querySelector('.btn-text');
            const spinnerSpan = loginBtn.querySelector('.btn-spinner');
            textSpan.style.display = 'none';
            spinnerSpan.style.display = 'inline-block';
            loginBtn.disabled = true;

            try {
                const response = await fetch('/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken()
                    },
                    body: JSON.stringify({ email, password })
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    loginSuccess.textContent = data.message;
                    loginSuccess.style.display = 'block';
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 1000);
                } else {
                    loginError.textContent = data.message || 'فشل تسجيل الدخول. يرجى التحقق من البيانات والتحول مجدداً.';
                    loginError.style.display = 'block';
                    textSpan.style.display = 'inline-block';
                    spinnerSpan.style.display = 'none';
                    loginBtn.disabled = false;
                }
            } catch (err) {
                console.error(err);
                loginError.textContent = 'حدث خطأ في الاتصال بالخادم. يرجى المحاولة لاحقاً.';
                loginError.style.display = 'block';
                textSpan.style.display = 'inline-block';
                spinnerSpan.style.display = 'none';
                loginBtn.disabled = false;
            }
        });
    }
};

// Initialise Register Page Javascript
window.initRegisterPage = function() {
    setupPasswordToggles();
    setupPasswordStrength();
    setupRoleToggle();
    setupOtpInputFlow();

    const registerBtn = document.getElementById('registerBtn');
    const regError = document.getElementById('reg-error');
    const regSuccess = document.getElementById('reg-success');
    
    if (registerBtn) {
        registerBtn.addEventListener('click', async function(e) {
            e.preventDefault();

            // Clear previous alerts
            regError.style.display = 'none';
            regError.textContent = '';
            regSuccess.style.display = 'none';
            regSuccess.textContent = '';

            const fname = document.getElementById('fname').value.trim();
            const mname = document.getElementById('mname').value.trim();
            const lname = document.getElementById('lname').value.trim();
            const email = document.getElementById('reg-email').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const role = document.querySelector('input[name="role"]:checked').value;
            const password = document.getElementById('reg-password').value;
            const confirmPassword = document.getElementById('reg-confirm').value;

            // Optional/Required fields for Instructor
            const specialty = document.getElementById('specialty') ? document.getElementById('specialty').value : '';
            const bio = document.getElementById('bio') ? document.getElementById('bio').value.trim() : '';

            // Simple client side checks
            if (!fname || !lname || !email || !password || !confirmPassword) {
                regError.textContent = 'يرجى ملء كافة الحقول الأساسية المطلوبة.';
                regError.style.display = 'block';
                window.scrollTo({ top: 0, behavior: 'smooth' });
                return;
            }

            if (password !== confirmPassword) {
                regError.textContent = 'كلمتا المرور غير متطابقتين.';
                regError.style.display = 'block';
                window.scrollTo({ top: 0, behavior: 'smooth' });
                return;
            }

            if (role === 'instructor') {
                if (!specialty || !bio) {
                    regError.textContent = 'يرجى كتابة التخصص والنبذة التعريفية للمدربين.';
                    regError.style.display = 'block';
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                    return;
                }
            }

            // Show spinner
            const textSpan = registerBtn.querySelector('.btn-text');
            const spinnerSpan = registerBtn.querySelector('.btn-spinner');
            textSpan.style.display = 'none';
            spinnerSpan.style.display = 'inline-block';
            registerBtn.disabled = true;

            const postData = {
                first_name: fname,
                second_name: mname,
                last_name: lname,
                email: email,
                phone_number: phone,
                role: role,
                password: password,
                medical_specialization: specialty,
                personal_brief: bio
            };

            try {
                const response = await fetch('/register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken()
                    },
                    body: JSON.stringify(postData)
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    regSuccess.textContent = data.message;
                    regSuccess.style.display = 'block';

                    setTimeout(() => {
                        if (data.role === 'student') {
                            // Show OTP Card, hide register card
                            document.getElementById('registerCard').style.display = 'none';
                            document.getElementById('otpCard').style.display = 'block';
                            document.getElementById('otpEmailDisplay').textContent = email;
                            
                            // Log OTP to developer console for testing convenience
                            console.log("SIMULATED SIGNUP OTP:", data.otp);
                            alert("كود التحقق التجريبي هو: " + data.otp);
                        } else {
                            // Instructor goes to pending review screen
                            document.getElementById('registerCard').style.display = 'none';
                            document.getElementById('pendingCard').style.display = 'block';
                        }
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }, 1000);

                } else {
                    // Display validation errors or general message
                    if (data.errors) {
                        const errorMsg = Object.values(data.errors).flat().join('<br>');
                        regError.innerHTML = errorMsg;
                    } else {
                        regError.textContent = data.message || 'حدث خطأ أثناء إنشاء الحساب. يرجى المحاولة لاحقاً.';
                    }
                    regError.style.display = 'block';
                    textSpan.style.display = 'inline-block';
                    spinnerSpan.style.display = 'none';
                    registerBtn.disabled = false;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            } catch (err) {
                console.error(err);
                regError.textContent = 'حدث خطأ في الاتصال بالخادم. يرجى المحاولة لاحقاً.';
                regError.style.display = 'block';
                textSpan.style.display = 'inline-block';
                spinnerSpan.style.display = 'none';
                registerBtn.disabled = false;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        });
    }
};

// Auto-focus flow for OTP input boxes
function setupOtpInputFlow() {
    const inputs = document.querySelectorAll('.otp-inputs .otp-input');
    if (inputs.length === 0) return;

    inputs.forEach((input, index) => {
        // Focus first input automatically when showing card
        if (index === 0) {
            setTimeout(() => input.focus(), 100);
        }

        input.addEventListener('input', function(e) {
            const val = this.value;
            // Filter non-numeric characters
            this.value = val.replace(/[^0-9]/g, '');

            if (this.value.length >= 1) {
                // Focus next
                if (index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            }
        });

        input.addEventListener('keydown', function(e) {
            if (e.key === 'Backspace' && this.value.length === 0) {
                // Focus previous
                if (index > 0) {
                    inputs[index - 1].focus();
                }
            }
        });
    });

    // Verify OTP form submit
    const verifyOtpBtn = document.getElementById('verifyOtpBtn');
    const otpError = document.getElementById('otp-error');
    const otpSuccess = document.getElementById('otp-success');

    if (verifyOtpBtn) {
        verifyOtpBtn.addEventListener('click', async function(e) {
            e.preventDefault();

            otpError.style.display = 'none';
            otpError.textContent = '';
            otpSuccess.style.display = 'none';
            otpSuccess.textContent = '';

            // Concatenate OTP values
            let otpCode = '';
            inputs.forEach(input => {
                otpCode += input.value;
            });

            if (otpCode.length < 6) {
                otpError.textContent = 'يرجى كتابة كود التحقق كاملاً (6 أرقام).';
                otpError.style.display = 'block';
                return;
            }

            // Show spinner
            const textSpan = verifyOtpBtn.querySelector('.btn-text');
            const spinnerSpan = verifyOtpBtn.querySelector('.btn-spinner');
            textSpan.style.display = 'none';
            spinnerSpan.style.display = 'inline-block';
            verifyOtpBtn.disabled = true;

            try {
                const response = await fetch('/verify-otp', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken()
                    },
                    body: JSON.stringify({ otp: otpCode })
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    otpSuccess.textContent = data.message;
                    otpSuccess.style.display = 'block';
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 1000);
                } else {
                    otpError.textContent = data.message || 'رمز التحقق غير صحيح.';
                    otpError.style.display = 'block';
                    textSpan.style.display = 'inline-block';
                    spinnerSpan.style.display = 'none';
                    verifyOtpBtn.disabled = false;
                }
            } catch (err) {
                console.error(err);
                otpError.textContent = 'حدث خطأ في الاتصال بالخادم. يرجى المحاولة لاحقاً.';
                otpError.style.display = 'block';
                textSpan.style.display = 'inline-block';
                spinnerSpan.style.display = 'none';
                verifyOtpBtn.disabled = false;
            }
        });
    }

    // Resend OTP Action
    const resendOtpBtn = document.getElementById('resendOtp');
    if (resendOtpBtn) {
        resendOtpBtn.addEventListener('click', async function(e) {
            e.preventDefault();
            
            otpError.style.display = 'none';
            otpSuccess.style.display = 'none';

            try {
                const response = await fetch('/resend-otp', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': getCsrfToken()
                    }
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    otpSuccess.textContent = data.message;
                    otpSuccess.style.display = 'block';
                    console.log("SIMULATED SIGNUP RESENT OTP:", data.otp);
                    alert("كود التحقق الجديد هو: " + data.otp);
                } else {
                    otpError.textContent = data.message || 'فشل إعادة إرسال الكود.';
                    otpError.style.display = 'block';
                }
            } catch (err) {
                console.error(err);
                otpError.textContent = 'حدث خطأ أثناء محاولة إرسال الكود.';
                otpError.style.display = 'block';
            }
        });
    }

    // Back to register action
    const backToRegister = document.getElementById('backToRegister');
    if (backToRegister) {
        backToRegister.addEventListener('click', function(e) {
            e.preventDefault();
            // Show register card, hide OTP card
            document.getElementById('registerCard').style.display = 'block';
            document.getElementById('otpCard').style.display = 'none';
        });
    }
}
