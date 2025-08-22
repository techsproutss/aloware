<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register - Aloware</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #DC2626, #1F2937);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            overflow: hidden;
            max-width: 900px;
            width: 100%;
        }

        .register-left {
            background: linear-gradient(135deg, #DC2626, #1F2937);
            color: white;
            padding: 40px;
            text-align: center;
        }

        .register-right {
            padding: 40px;
        }

        .register-title {
            color: #1F2937;
            font-weight: 600;
            font-size: 28px;
            margin-bottom: 30px;
            text-align: center;
        }

        .form-control {
            border-radius: 8px;
            border: 2px solid #e5e7eb;
            padding: 12px 16px;
            font-size: 16px;
            margin-bottom: 20px;
        }

        .form-control:focus {
            border-color: #DC2626;
            box-shadow: 0 0 0 0.2rem rgba(220, 38, 38, 0.25);
        }

        .btn-primary {
            background: #DC2626;
            border: none;
            border-radius: 8px;
            padding: 12px 24px;
            font-weight: 600;
            width: 100%;
        }

        .btn-primary:hover {
            background: #B91C1C;
        }

        .benefit-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .benefit-item i {
            color: #FCD34D;
            margin-right: 12px;
            width: 20px;
        }

        .login-link {
            color: #DC2626;
            text-decoration: none;
        }

        .login-link:hover {
            color: #B91C1C;
        }

        @media (max-width: 768px) {
            .register-container {
                margin: 10px;
            }
            
            .register-left,
            .register-right {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="row g-0">
            <!-- Left Side - Branding -->
            <div class="col-lg-5 d-none d-lg-block">
                <div class="register-left h-100 d-flex flex-column justify-content-center">
                    <div class="mb-4">
                        <img src="{{ asset('assets/brand/logo.png') }}" width="120" alt="Aloware Logo" class="mb-3">
                        <h3 class="mb-2">Join Aloware</h3>
                        <h5 class="mb-4" style="opacity: 0.9;">Premium Cookware Partner</h5>
                        <p style="opacity: 0.8;">Create your account to access our premium tri-ply cookware collection and exclusive wholesale pricing.</p>
                    </div>
                    
                    <div class="benefits">
                        <div class="benefit-item">
                            <i class="fas fa-utensils"></i>
                            <span>Premium Cookware Access</span>
                        </div>
                        <div class="benefit-item">
                            <i class="fas fa-percentage"></i>
                            <span>Wholesale Pricing</span>
                        </div>
                        <div class="benefit-item">
                            <i class="fas fa-shipping-fast"></i>
                            <span>Fast Delivery</span>
                        </div>
                        <div class="benefit-item">
                            <i class="fas fa-headset"></i>
                            <span>Dedicated Support</span>
                        </div>
                        <div class="benefit-item">
                            <i class="fas fa-shield-alt"></i>
                            <span>Quality Guarantee</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Side - Register Form -->
            <div class="col-lg-7">
                <div class="register-right">
                    <!-- Mobile Logo -->
                    <div class="d-lg-none text-center mb-4">
                        <img src="{{ asset('assets/brand/logo.png') }}" width="80" alt="Aloware Logo" class="mb-2">
                        <h4 style="color: #DC2626;">Aloware</h4>
                    </div>
                    
                    <h2 class="register-title">Create Account</h2>
                    
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        
                        <!-- Name -->
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name') }}" 
                                   required 
                                   autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Email Address -->
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}" 
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Password -->
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   id="password" 
                                   name="password" 
                                   required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Confirm Password -->
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirm Password</label>
                            <input type="password" 
                                   class="form-control" 
                                   id="password_confirmation" 
                                   name="password_confirmation" 
                                   required>
                        </div>
                        
                        <!-- Terms and Conditions -->
                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                            <label class="form-check-label" for="terms">
                                I agree to the <a href="#" class="login-link">Terms & Conditions</a> and <a href="#" class="login-link">Privacy Policy</a>
                            </label>
                        </div>
                        
                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary mb-3">
                            <i class="fas fa-user-plus me-2"></i>
                            Create Account
                        </button>
                        
                        <!-- Login Link -->
                        <div class="text-center">
                            <a href="{{ route('login') }}" class="login-link">
                                Already have an account? Sign in
                            </a>
                        </div>
                    </form>
                    
                    <div class="text-center mt-4">
                        <small class="text-muted">
                            <i class="fas fa-lock me-1"></i>
                            Your information is secure with us
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>