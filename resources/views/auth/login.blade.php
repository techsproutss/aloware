<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Exvora Elights</title>
    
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
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            background: var(--white);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            max-width: 1000px;
            width: 100%;
        }

        .login-left {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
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

        .login-left::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: repeating-linear-gradient(
                45deg,
                transparent,
                transparent 10px,
                rgba(255,255,255,0.05) 10px,
                rgba(255,255,255,0.05) 20px
            );
            animation: slide 20s linear infinite;
        }

        @keyframes slide {
            0% { transform: translateX(-50px); }
            100% { transform: translateX(0px); }
        }

        .login-left .content {
            position: relative;
            z-index: 2;
        }

        

        .login-right {
            padding: 60px 40px;
        }

        .login-title {
            color: var(--dark-gray);
            font-weight: 700;
            font-size: 32px;
            margin-bottom: 10px;
            text-align: center;
        }

        .login-subtitle {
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
        }

        .form-control:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 0.2rem rgba(46, 90, 135, 0.25);
        }

        .form-floating > label {
            padding: 15px 20px;
            color: #666;
            font-weight: 500;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            border: none;
            border-radius: 12px;
            padding: 15px 30px;
            font-weight: 600;
            font-size: 16px;
            width: 100%;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--secondary-blue), var(--primary-blue));
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(46, 90, 135, 0.3);
        }

        .remember-me {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
        }

        .form-check-input {
            width: 20px;
            height: 20px;
            margin-right: 10px;
            border: 2px solid #ddd;
            border-radius: 4px;
        }

        .form-check-input:checked {
            background-color: var(--primary-blue);
            border-color: var(--primary-blue);
        }

        .forgot-password {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .forgot-password:hover {
            color: var(--secondary-blue);
        }

        .session-status {
            background: linear-gradient(135deg, #d4edda, #c3e6cb);
            color: #155724;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            border: none;
            font-weight: 500;
        }

        .error-message {
            color: #dc3545;
            font-size: 14px;
            margin-top: 5px;
            font-weight: 500;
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

        .features {
            margin-top: 40px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            opacity: 0.9;
        }

        .feature-item i {
            color: var(--gold);
            margin-right: 15px;
            font-size: 20px;
            width: 30px;
        }

        @media (max-width: 768px) {
            .login-container {
                margin: 10px;
            }
            
            .login-left,
            .login-right {
                padding: 40px 30px;
            }
            
            .login-title {
                font-size: 28px;
            }
            
            .features {
                display: none;
            }
        }

        @media (max-width: 576px) {
            .login-left,
            .login-right {
                padding: 30px 20px;
            }
            
            .login-title {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="row g-0">
            <!-- Left Side - Branding -->
            <div class="col-lg-5 d-none d-lg-block">
                <div class="login-left h-100">
                    <div class="content">
                        <div class="brand-logo">
                            <img src="{{ asset('assets/brand/logo.png') }}" style="padding: 5px; border-radius:12px;" width="150" alt="logo">
                        </div>
                        <h3 class="mb-3" style="font-weight: 700;">Exvora Elights</h3>
                        <h5 class="mb-4" style="font-weight: 400; opacity: 0.9;">Premium Metal Products</h5>
                        <p class="mb-4" style="opacity: 0.8;">Welcome back! Please sign in to access your admin dashboard and manage your product catalog.</p>
                        
                        <div class="features">
                            <div class="feature-item">
                                <i class="fas fa-chart-line"></i>
                                <span>Analytics Dashboard</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-boxes"></i>
                                <span>Product Management</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-users"></i>
                                <span>Customer Insights</span>
                            </div>
                            <div class="feature-item">
                                <i class="fas fa-shield-alt"></i>
                                <span>Secure Platform</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Side - Login Form -->
            <div class="col-lg-7">
                <div class="login-right">
                    <!-- Mobile Logo -->
                    <div class="d-lg-none text-center mb-4">
                        <div class="brand-logo mx-auto" style="background: var(--primary-blue);">
                            <i class="fas fa-cog"></i>
                        </div>
                        <h4 class="mt-3" style="color: var(--primary-blue); font-weight: 700;">Exvora Elights</h4>
                    </div>
                    
                    <h2 class="login-title">Welcome Back</h2>
                    <p class="login-subtitle">Please sign in to your account</p>
                    
                    <!-- Session Status -->
                    <div id="session-status" class="session-status" style="display: none;"></div>
                    
                    <form method="POST" action="{{ route('login') }}" id="loginForm">
                        @csrf
                        
                        <!-- Email Address -->
                        <div class="form-floating">
                            <input type="email" 
                                   class="form-control" 
                                   id="email" 
                                   name="email" 
                                   placeholder="Email"
                                   value="{{ old('email') }}" 
                                   required 
                                   autofocus 
                                   autocomplete="username">
                            <label for="email">Email Address</label>
                            <div class="error-message" id="email-error"></div>
                        </div>
                        
                        <!-- Password -->
                        <div class="form-floating">
                            <input type="password" 
                                   class="form-control" 
                                   id="password" 
                                   name="password" 
                                   placeholder="Password"
                                   required 
                                   autocomplete="current-password">
                            <label for="password">Password</label>
                            <div class="error-message" id="password-error"></div>
                        </div>
                        
                        <!-- Remember Me -->
                        <div class="remember-me">
                            <input type="checkbox" 
                                   class="form-check-input" 
                                   id="remember_me" 
                                   name="remember">
                            <label class="form-check-label" for="remember_me">
                                Remember me
                            </label>
                        </div>
                        
                        <!-- Submit Button and Forgot Password -->
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3">
                            {{-- <a href="{{ route('password.request') }}" class="forgot-password">
                                Forgot your password?
                            </a>--}}
                            <button type="submit" class="btn btn-primary" id="loginBtn">
                                <i class="fas fa-sign-in-alt me-2"></i>
                                Log in
                            </button>
                        </div> 
                    </form>
                    
                    
                    <div class="text-center mt-5">
                        <small class="text-muted">
                            <i class="fas fa-lock me-1"></i>
                            Your data is protected with enterprise-grade security
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Form submission handler
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const loginBtn = document.getElementById('loginBtn');
            const originalText = loginBtn.innerHTML;
            
            // Show loading state
            loginBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Signing in...';
            loginBtn.disabled = true;
            
            // Clear previous errors
            document.querySelectorAll('.error-message').forEach(el => el.textContent = '');
            document.querySelectorAll('.form-control').forEach(el => el.classList.remove('is-invalid'));
            
            // Re-enable button after 10 seconds (in case of network issues)
            setTimeout(() => {
                loginBtn.innerHTML = originalText;
                loginBtn.disabled = false;
            }, 10000);
        });
        
        // Show session status if exists
        const urlParams = new URLSearchParams(window.location.search);
        const status = urlParams.get('status');
        if (status) {
            const statusDiv = document.getElementById('session-status');
            statusDiv.textContent = status;
            statusDiv.style.display = 'block';
        }
        
        // Enhanced form validation
        const form = document.getElementById('loginForm');
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        
        function validateEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }
        
        function showError(inputId, message) {
            const input = document.getElementById(inputId);
            const errorDiv = document.getElementById(inputId + '-error');
            
            input.classList.add('is-invalid');
            errorDiv.textContent = message;
        }
        
        function clearError(inputId) {
            const input = document.getElementById(inputId);
            const errorDiv = document.getElementById(inputId + '-error');
            
            input.classList.remove('is-invalid');
            errorDiv.textContent = '';
        }
        
        // Real-time validation
        emailInput.addEventListener('blur', function() {
            if (this.value && !validateEmail(this.value)) {
                showError('email', 'Please enter a valid email address');
            } else {
                clearError('email');
            }
        });
        
        emailInput.addEventListener('input', function() {
            if (this.classList.contains('is-invalid') && validateEmail(this.value)) {
                clearError('email');
            }
        });
        
        passwordInput.addEventListener('input', function() {
            if (this.classList.contains('is-invalid') && this.value.length > 0) {
                clearError('password');
            }
        });
        
        // Form validation on submit
        form.addEventListener('submit', function(e) {
            let hasErrors = false;
            
            // Validate email
            if (!emailInput.value) {
                showError('email', 'Email is required');
                hasErrors = true;
            } else if (!validateEmail(emailInput.value)) {
                showError('email', 'Please enter a valid email address');
                hasErrors = true;
            }
            
            // Validate password
            if (!passwordInput.value) {
                showError('password', 'Password is required');
                hasErrors = true;
            }
            
            if (hasErrors) {
                e.preventDefault();
                
                // Reset button state
                const loginBtn = document.getElementById('loginBtn');
                loginBtn.innerHTML = '<i class="fas fa-sign-in-alt me-2"></i>Log in';
                loginBtn.disabled = false;
            }
        });
        
        // Focus management
        document.addEventListener('DOMContentLoaded', function() {
            // Focus first input with error or empty required field
            const invalidInput = document.querySelector('.form-control.is-invalid');
            const emptyRequiredInput = document.querySelector('.form-control[required]:not([value])');
            
            if (invalidInput) {
                invalidInput.focus();
            } else if (emptyRequiredInput) {
                emptyRequiredInput.focus();
            }
        });
        
        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Alt + L to focus email
            if (e.altKey && e.key === 'l') {
                e.preventDefault();
                emailInput.focus();
            }
            
            // Alt + P to focus password
            if (e.altKey && e.key === 'p') {
                e.preventDefault();
                passwordInput.focus();
            }
        });
    </script>
</body>
</html>