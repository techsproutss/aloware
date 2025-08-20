<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register - Exora Elights</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-blue: #2E5A87;
            --secondary-blue: #4A7BA7;
            --gold: #D4A574;
            --dark-gray: #2C2C2C;
            --light-gray: #F8F9FA;
            --white: #FFFFFF;
            --success: #28a745;
            --danger: #dc3545;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--gold), #B8954E);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-container {
            background: var(--white);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            overflow: hidden;
            max-width: 1100px;
            width: 100%;
        }

        .register-left {
            background: linear-gradient(135deg, var(--gold), #B8954E);
            color: white;
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .register-left::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: repeating-linear-gradient(
                45deg,
                transparent,
                transparent 15px,
                rgba(255,255,255,0.08) 15px,
                rgba(255,255,255,0.08) 30px
            );
            animation: slideRegister 25s linear infinite;
        }

        @keyframes slideRegister {
            0% { transform: translateX(-60px) rotate(0deg); }
            100% { transform: translateX(0px) rotate(360deg); }
        }

        .register-left .content {
            position: relative;
            z-index: 2;
        }

        .brand-logo {
            width: 90px;
            height: 90px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255,255,255,0.3);
        }

        .brand-logo i {
            font-size: 40px;
            color: white;
        }

        .register-right {
            padding: 60px 40px;
        }

        .register-title {
            color: var(--dark-gray);
            font-weight: 700;
            font-size: 32px;
            margin-bottom: 10px;
            text-align: center;
        }

        .register-subtitle {
            color: #666;
            text-align: center;
            margin-bottom: 40px;
        }

        .form-floating {
            margin-bottom: 20px;
        }

        .form-control {
            border-radius: 12px;
            border: 2px solid #eee;
            padding: 15px 20px;
            height: auto;
            font-size: 16px;
            transition: all 0.3s ease;
            position: relative;
        }

        .form-control:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 0.2rem rgba(212, 165, 116, 0.25);
        }

        .form-control.is-valid {
            border-color: var(--success);
        }

        .form-control.is-invalid {
            border-color: var(--danger);
        }

        .form-floating > label {
            padding: 15px 20px;
            color: #666;
            font-weight: 500;
        }

        .input-group {
            margin-bottom: 20px;
        }

        .input-group .form-control {
            border-right: none;
            border-radius: 12px 0 0 12px;
        }

        .input-group .btn-outline-secondary {
            border-left: none;
            border-radius: 0 12px 12px 0;
            border-color: #eee;
            color: #666;
            background: #f8f9fa;
        }

        .input-group .btn-outline-secondary:hover {
            background: var(--gold);
            border-color: var(--gold);
            color: white;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--gold), #B8954E);
            border: none;
            border-radius: 12px;
            padding: 15px 30px;
            font-weight: 600;
            font-size: 16px;
            width: 100%;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #B8954E, var(--gold));
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(212, 165, 116, 0.4);
        }

        .login-link {
            color: var(--gold);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .login-link:hover {
            color: #B8954E;
        }

        .error-message {
            color: var(--danger);
            font-size: 14px;
            margin-top: 5px;
            font-weight: 500;
        }

        .success-message {
            color: var(--success);
            font-size: 14px;
            margin-top: 5px;
            font-weight: 500;
        }

        .password-strength {
            margin-top: 10px;
        }

        .strength-meter {
            height: 6px;
            background: #f0f0f0;
            border-radius: 3px;
            overflow: hidden;
            margin-bottom: 10px;
        }

        .strength-meter-fill {
            height: 100%;
            transition: all 0.3s ease;
            border-radius: 3px;
        }

        .strength-text {
            font-size: 12px;
            font-weight: 500;
        }

        .strength-weak .strength-meter-fill {
            width: 25%;
            background: var(--danger);
        }

        .strength-fair .strength-meter-fill {
            width: 50%;
            background: #ffc107;
        }

        .strength-good .strength-meter-fill {
            width: 75%;
            background: #fd7e14;
        }

        .strength-strong .strength-meter-fill {
            width: 100%;
            background: var(--success);
        }

        .benefits {
            margin-top: 40px;
        }

        .benefit-item {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            opacity: 0.9;
        }

        .benefit-item i {
            color: rgba(255,255,255,0.8);
            margin-right: 15px;
            font-size: 18px;
            width: 25px;
        }

        .divider {
            text-align: center;
            margin: 30px 0;
            position: relative;
        }

        .divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #eee;
        }

        .divider span {
            background: white;
            padding: 0 20px;
            color: #666;
            font-size: 14px;
        }

        .validation-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 5;
        }

        .form-floating {
            position: relative;
        }

        @media (max-width: 768px) {
            .register-container {
                margin: 10px;
            }
            
            .register-left,
            .register-right {
                padding: 40px 30px;
            }
            
            .register-title {
                font-size: 28px;
            }
            
            .benefits {
                display: none;
            }
        }

        @media (max-width: 576px) {
            .register-left,
            .register-right {
                padding: 30px 20px;
            }
            
            .register-title {
                font-size: 24px;
            }
        }

        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="row g-0">
            <!-- Left Side - Branding -->
            <div class="col-lg-5 d-none d-lg-block">
                <div class="register-left h-100">
                    <div class="content">
                        <div class="brand-logo">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h3 class="mb-3" style="font-weight: 700;">Join Exora Elights</h3>
                        <h5 class="mb-4" style="font-weight: 400; opacity: 0.9;">Start Your Journey</h5>
                        <p class="mb-4" style="opacity: 0.8;">Create your account to access premium metal products and exclusive wholesale pricing.</p>
                        
                        <div class="benefits">
                            <div class="benefit-item">
                                <i class="fas fa-crown"></i>
                                <span>Premium Product Access</span>
                            </div>
                            <div class="benefit-item">
                                <i class="fas fa-percentage"></i>
                                <span>Wholesale Pricing</span>
                            </div>
                            <div class="benefit-item">
                                <i class="fas fa-shipping-fast"></i>
                                <span>Priority Shipping</span>
                            </div>
                            <div class="benefit-item">
                                <i class="fas fa-headset"></i>
                                <span>24/7 Support</span>
                            </div>
                            <div class="benefit-item">
                                <i class="fas fa-certificate"></i>
                                <span>Quality Guarantee</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Side - Register Form -->
            <div class="col-lg-7">
                <div class="register-right">
                    <!-- Mobile Logo -->
                    <div class="d-lg-none text-center mb-4">
                        <div class="brand-logo mx-auto" style="background: var(--gold);">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h4 class="mt-3" style="color: var(--gold); font-weight: 700;">Exora Elights</h4>
                    </div>
                    
                    <h2 class="register-title">Create Account</h2>
                    <p class="register-subtitle">Join our premium metal products platform</p>
                    
                    <form method="POST" action="{{ route('register') }}" id="registerForm">
                        @csrf
                        
                        <!-- Name -->
                        <div class="form-floating">
                            <input type="text" 
                                   class="form-control" 
                                   id="name" 
                                   name="name" 
                                   placeholder="Full Name"
                                   value="{{ old('name') }}" 
                                   required 
                                   autofocus 
                                   autocomplete="name">
                            <label for="name">Full Name</label>
                            <div class="validation-icon" id="name-icon"></div>
                            <div class="error-message" id="name-error"></div>
                        </div>
                        
                        <!-- Email Address -->
                        <div class="form-floating">
                            <input type="email" 
                                   class="form-control" 
                                   id="email" 
                                   name="email" 
                                   placeholder="Email Address"
                                   value="{{ old('email') }}" 
                                   required 
                                   autocomplete="username">
                            <label for="email">Email Address</label>
                            <div class="validation-icon" id="email-icon"></div>
                            <div class="error-message" id="email-error"></div>
                        </div>
                        
                        <!-- Password -->
                        <div class="form-floating">
                            <div class="input-group">
                                <input type="password" 
                                       class="form-control" 
                                       id="password" 
                                       name="password" 
                                       placeholder="Password"
                                       required 
                                       autocomplete="new-password">
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="validation-icon" id="password-icon" style="right: 60px;"></div>
                            <div class="error-message" id="password-error"></div>
                            
                            <!-- Password Strength Indicator -->
                            <div class="password-strength" id="passwordStrength" style="display: none;">
                                <div class="strength-meter">
                                    <div class="strength-meter-fill"></div>
                                </div>
                                <div class="strength-text"></div>
                            </div>
                        </div>
                        
                        <!-- Confirm Password -->
                        <div class="form-floating">
                            <div class="input-group">
                                <input type="password" 
                                       class="form-control" 
                                       id="password_confirmation" 
                                       name="password_confirmation" 
                                       placeholder="Confirm Password"
                                       required 
                                       autocomplete="new-password">
                                <button class="btn btn-outline-secondary" type="button" id="togglePasswordConfirm">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="validation-icon" id="password_confirmation-icon" style="right: 60px;"></div>
                            <div class="error-message" id="password_confirmation-error"></div>
                        </div>
                        
                        <!-- Terms and Conditions -->
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                            <label class="form-check-label" for="terms">
                                I agree to the <a href="#" class="login-link">Terms & Conditions</a> and <a href="#" class="login-link">Privacy Policy</a>
                            </label>
                            <div class="error-message" id="terms-error"></div>
                        </div>
                        
                        <!-- Submit Button and Login Link -->
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3 mb-4">
                            <a href="{{ route('login') }}" class="login-link">
                                Already registered? Sign in
                            </a>
                            <button type="submit" class="btn btn-primary" id="registerBtn">
                                <i class="fas fa-user-plus me-2"></i>
                                Create Account
                            </button>
                        </div>
                    </form>
                    
                    <div class="divider">
                        <span>Secure Registration</span>
                    </div>
                    
                    <div class="text-center">
                        <small class="text-muted">
                            <i class="fas fa-shield-alt me-1"></i>
                            Your information is protected with enterprise-grade security
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Form elements
        const form = document.getElementById('registerForm');
        const nameInput = document.getElementById('name');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const passwordConfirmInput = document.getElementById('password_confirmation');
        const termsCheckbox = document.getElementById('terms');
        const registerBtn = document.getElementById('registerBtn');
        
        // Password toggle functionality
        document.getElementById('togglePassword').addEventListener('click', function() {
            const password = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
        
        document.getElementById('togglePasswordConfirm').addEventListener('click', function() {
            const password = document.getElementById('password_confirmation');
            const icon = this.querySelector('i');
            
            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
        
        // Validation functions
        function validateName(name) {
            return name.length >= 2 && /^[a-zA-Z\s]+$/.test(name);
        }
        
        function validateEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }
        
        function validatePassword(password) {
            return password.length >= 8;
        }
        
        function getPasswordStrength(password) {
            let strength = 0;
            let feedback = [];
            
            if (password.length >= 8) strength++;
            else feedback.push('At least 8 characters');
            
            if (/[a-z]/.test(password)) strength++;
            else feedback.push('Lowercase letter');
            
            if (/[A-Z]/.test(password)) strength++;
            else feedback.push('Uppercase letter');
            
            if (/[0-9]/.test(password)) strength++;
            else feedback.push('Number');
            
            if (/[^a-zA-Z0-9]/.test(password)) strength++;
            else feedback.push('Special character');
            
            const levels = ['Very Weak', 'Weak', 'Fair', 'Good', 'Strong'];
            const classes = ['', 'strength-weak', 'strength-fair', 'strength-good', 'strength-strong'];
            
            return {
                score: strength,
                level: levels[strength] || 'Very Weak',
                className: classes[strength] || '',
                feedback: feedback
            };
        }
        
        function showError(inputId, message) {
            const input = document.getElementById(inputId);
            const errorDiv = document.getElementById(inputId + '-error');
            const icon = document.getElementById(inputId + '-icon');
            
            input.classList.add('is-invalid');
            input.classList.remove('is-valid');
            errorDiv.textContent = message;
            
            if (icon) {
                icon.innerHTML = '<i class="fas fa-times text-danger"></i>';
            }
        }
        
        function showSuccess(inputId, message = '') {
            const input = document.getElementById(inputId);
            const errorDiv = document.getElementById(inputId + '-error');
            const icon = document.getElementById(inputId + '-icon');
            
            input.classList.add('is-valid');
            input.classList.remove('is-invalid');
            errorDiv.textContent = '';
            
            if (icon) {
                icon.innerHTML = '<i class="fas fa-check text-success"></i>';
            }
            
            if (message) {
                errorDiv.innerHTML = `<span class="success-message">${message}</span>`;
            }
        }
        
        function clearValidation(inputId) {
            const input = document.getElementById(inputId);
            const errorDiv = document.getElementById(inputId + '-error');
            const icon = document.getElementById(inputId + '-icon');
            
            input.classList.remove('is-invalid', 'is-valid');
            errorDiv.textContent = '';
            
            if (icon) {
                icon.innerHTML = '';
            }
        }
        
        // Real-time validation
        nameInput.addEventListener('input', function() {
            const name = this.value.trim();
            
            if (name.length === 0) {
                clearValidation('name');
            } else if (!validateName(name)) {
                showError('name', 'Name should contain only letters and spaces');
            } else {
                showSuccess('name');
            }
        });
        
        emailInput.addEventListener('input', function() {
            const email = this.value.trim();
            
            if (email.length === 0) {
                clearValidation('email');
            } else if (!validateEmail(email)) {
                showError('email', 'Please enter a valid email address');
            } else {
                showSuccess('email');
            }
        });
        
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            const strengthIndicator = document.getElementById('passwordStrength');
            
            if (password.length === 0) {
                clearValidation('password');
                strengthIndicator.style.display = 'none';
                return;
            }
            
            const strength = getPasswordStrength(password);
            
            // Show strength indicator
            strengthIndicator.style.display = 'block';
            strengthIndicator.className = `password-strength ${strength.className}`;
            strengthIndicator.querySelector('.strength-text').textContent = 
                `${strength.level}${strength.feedback.length ? ' - Missing: ' + strength.feedback.join(', ') : ''}`;
            
            // Validation
            if (!validatePassword(password)) {
                showError('password', 'Password must be at least 8 characters long');
            } else if (strength.score < 3) {
                showError('password', 'Password is too weak');
            } else {
                showSuccess('password');
            }
            
            // Revalidate password confirmation
            if (passwordConfirmInput.value) {
                validatePasswordConfirmation();
            }
        });
        
        function validatePasswordConfirmation() {
            const password = passwordInput.value;
            const confirmPassword = passwordConfirmInput.value;
            
            if (confirmPassword.length === 0) {
                clearValidation('password_confirmation');
            } else if (password !== confirmPassword) {
                showError('password_confirmation', 'Passwords do not match');
            } else {
                showSuccess('password_confirmation');
            }
        }
        
        passwordConfirmInput.addEventListener('input', validatePasswordConfirmation);
        
        // Form submission
        form.addEventListener('submit', function(e) {
            let hasErrors = false;
            
            // Validate name
            if (!nameInput.value.trim()) {
                showError('name', 'Name is required');
                hasErrors = true;
            } else if (!validateName(nameInput.value.trim())) {
                showError('name', 'Please enter a valid name');
                hasErrors = true;
            }
            
            // Validate email
            if (!emailInput.value.trim()) {
                showError('email', 'Email is required');
                hasErrors = true;
            } else if (!validateEmail(emailInput.value.trim())) {
                showError('email', 'Please enter a valid email address');
                hasErrors = true;
            }
            
            // Validate password
            if (!passwordInput.value) {
                showError('password', 'Password is required');
                hasErrors = true;
            } else if (!validatePassword(passwordInput.value)) {
                showError('password', 'Password must be at least 8 characters long');
                hasErrors = true;
            } else {
                const strength = getPasswordStrength(passwordInput.value);
                if (strength.score < 3) {
                    showError('password', 'Password is too weak');
                    hasErrors = true;
                }
            }
            
            // Validate password confirmation
            if (!passwordConfirmInput.value) {
                showError('password_confirmation', 'Password confirmation is required');
                hasErrors = true;
            } else if (passwordInput.value !== passwordConfirmInput.value) {
                showError('password_confirmation', 'Passwords do not match');
                hasErrors = true;
            }
            
            // Validate terms
            if (!termsCheckbox.checked) {
                showError('terms', 'You must agree to the terms and conditions');
                hasErrors = true;
            }
            
            if (hasErrors) {
                e.preventDefault();
                
                // Reset button state
                registerBtn.innerHTML = '<i class="fas fa-user-plus me-2"></i>Create Account';
                registerBtn.disabled = false;
                
                // Focus first error field
                const firstError = document.querySelector('.form-control.is-invalid');
                if (firstError) {
                    firstError.focus();
                }
            } else {
                // Show loading state
                registerBtn.innerHTML = '<span class="loading-spinner me-2"></span>Creating Account...';
                registerBtn.disabled = true;
                
                // Re-enable after 15 seconds (in case of network issues)
                setTimeout(() => {
                    registerBtn.innerHTML = '<i class="fas fa-user-plus me-2"></i>Create Account';
                    registerBtn.disabled = false;
                }, 15000);
            }
        });
        
        // Terms checkbox validation
        termsCheckbox.addEventListener('change', function() {
            if (this.checked) {
                clearValidation('terms');
            }
        });
        
        // Focus management
        document.addEventListener('DOMContentLoaded', function() {
            nameInput.focus();
        });
        
        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Alt + N for name
            if (e.altKey && e.key === 'n') {
                e.preventDefault();
                nameInput.focus();
            }
            
            // Alt + E for email
            if (e.altKey && e.key === 'e') {
                e.preventDefault();
                emailInput.focus();
            }
            
            // Alt + P for password
            if (e.altKey && e.key === 'p') {
                e.preventDefault();
                passwordInput.focus();
            }
        });
    </script>
</body>
</html>