<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gas & Cylinder Management System - Login</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts - Inter (Modern Font) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: #0a1a2f;
        }
        
        .bg-image {
            background-image: url('https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80');
            background-size: cover;
            background-position: center;
            position: relative;
        }
        
        .bg-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(2, 18, 34, 0.98) 0%, rgba(8, 30, 52, 0.97) 100%);
        }
        
        .login-container {
            max-width: 420px;
            width: 100%;
            background: #0f1e33;
            padding: 45px;
            border-radius: 28px;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.03);
        }
        
        .brand-logo {
            margin-bottom: 35px;
        }
        
        .brand-logo img {
            height: 75px;
            filter: brightness(1.2) drop-shadow(0 4px 8px rgba(0, 0, 0, 0.3));
        }
        
        .welcome-title {
            color: #ffffff;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
            letter-spacing: -0.02em;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .welcome-subtitle {
            color: #9bb0c8;
            font-weight: 400;
            font-size: 15px;
            margin-bottom: 35px;
        }
        
        .form-label {
            color: #cbd5e1;
            font-weight: 500;
            font-size: 14px;
            margin-bottom: 8px;
            letter-spacing: 0.3px;
        }
        
        .form-control {
            border-radius: 14px;
            padding: 15px 18px;
            font-weight: 400;
            font-size: 15px;
            border: 1.5px solid #1e2f45;
            background: #0a182c;
            color: #ffffff;
            transition: all 0.2s ease;
        }
        
        .form-control::placeholder {
            color: #4a5f7a;
            font-weight: 300;
            font-size: 14px;
        }
        
        .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.2);
            outline: none;
            background: #0e1f38;
        }
        
        .form-control.is-invalid {
            border-color: #f87171;
            background-image: none;
        }
        
        .input-group {
            border-radius: 14px;
            overflow: hidden;
        }
        
        .input-group .form-control {
            border-right: none;
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }
        
        .input-group-text {
            background: #0a182c;
            border: 1.5px solid #1e2f45;
            border-left: none;
            padding: 0 18px;
            color: #9bb0c8;
            cursor: pointer;
            transition: color 0.2s ease;
        }
        
        .input-group-text:hover {
            color: #3b82f6;
        }
        
        .form-check-input {
            width: 18px;
            height: 18px;
            border: 2px solid #2d405b;
            border-radius: 4px;
            cursor: pointer;
            background-color: #0a182c;
        }
        
        .form-check-input:checked {
            background-color: #3b82f6;
            border-color: #3b82f6;
        }
        
        .form-check-label {
            color: #cbd5e1;
            font-size: 14px;
            font-weight: 400;
            cursor: pointer;
            padding-left: 6px;
        }
        
        .btn-login {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border: none;
            border-radius: 14px;
            padding: 15px 24px;
            font-weight: 600;
            font-size: 16px;
            color: #ffffff;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
            letter-spacing: 0.5px;
        }
        
        .btn-login:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(37, 99, 235, 0.5);
        }
        
        .btn-login i {
            margin-right: 12px;
            font-size: 18px;
        }
        
        .copyright {
            color: #4a5f7a;
            font-size: 13px;
            font-weight: 400;
            margin-top: 35px;
            text-align: center;
        }
        
        .welcome-text-large {
            font-size: 48px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 20px;
            line-height: 1.2;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
            letter-spacing: -0.02em;
        }
        
        .welcome-text-lead {
            font-size: 18px;
            font-weight: 400;
            color: #d1e0f0;
            margin-bottom: 45px;
            line-height: 1.7;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }
        
        .stats-box {
            background: rgba(10, 25, 45, 0.7);
            backdrop-filter: blur(10px);
            padding: 22px 32px;
            border-radius: 20px;
            border: 1px solid rgba(59, 130, 246, 0.3);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
        }
        
        .stats-box h3 {
            font-size: 36px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 6px;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
        }
        
        .stats-box p {
            font-size: 14px;
            font-weight: 500;
            color: #9bb0c8;
            margin-bottom: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .invalid-feedback {
            color: #f87171;
            font-size: 13px;
            font-weight: 400;
            margin-top: 8px;
            padding-left: 4px;
        }
        
        /* Alert styles */
        .alert {
            border-radius: 14px;
            padding: 16px 20px;
            font-size: 14px;
            margin-bottom: 25px;
            border: none;
            font-weight: 500;
        }
        
        .alert-danger {
            background: #2d1a1a;
            color: #fca5a5;
            border-left: 4px solid #ef4444;
        }
        
        .alert-success {
            background: #1a2d1a;
            color: #86efac;
            border-left: 4px solid #22c55e;
        }
        
        /* Decorative elements */
        .decorative-dots {
            opacity: 0.4;
        }
        
        .decorative-dots i {
            color: #3b82f6;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
        }
        
        @media (max-width: 992px) {
            .bg-image {
                display: none !important;
            }
            
            .login-side {
                width: 100% !important;
                background: #0a1a2f;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }
            
            .login-container {
                max-width: 440px;
                margin: 20px auto;
                background: #0f1e33;
            }
        }
        
        @media (max-width: 480px) {
            .login-container {
                padding: 35px 25px;
            }
            
            .welcome-title {
                font-size: 28px;
            }
            
            .welcome-text-large {
                font-size: 36px;
            }
            
            .stats-box {
                padding: 18px 22px;
            }
            
            .stats-box h3 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid h-100">
        <div class="row h-100">
            <!-- Login Form Side (4 columns) -->
            <div class="col-lg-4 login-side d-flex align-items-center justify-content-center p-4">
                <div class="login-container">
                    <div class="text-center">
                        <div class="brand-logo mb-3">
                            <div class="avatar-text avatar-lg bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i class="fas fa-burn fs-3"></i>
                            </div>
                        </div>
                        <h4 class="welcome-title fw-bold text-white mb-2">Gas & Cylinder ERP</h4>
                        <p class="welcome-subtitle text-white-50 mb-4">Sign in to manage stock, supplies & ledgers</p>
                    </div>

                    <!-- Display error/success messages here if needed -->
                    <div id="message-alert" class="alert d-none"></div>

                    <form id="loginForm" method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="mb-4">
                            <label for="email" class="form-label">Email address</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="admin@gas.com" required>
                            <div class="invalid-feedback" id="email-error"></div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                                <span class="input-group-text" id="togglePassword">
                                    <i class="fas fa-eye"></i>
                                </span>
                            </div>
                            <div class="invalid-feedback" id="password-error"></div>
                        </div>
                        
                        <div class="mb-4 d-flex justify-content-between align-items-center">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                <label class="form-check-label" for="remember">Remember me</label>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-login w-100">
                            <i class="fas fa-arrow-right-to-bracket me-2"></i>Sign In
                        </button>
                    </form>
                    
                    <div class="copyright text-center mt-4">
                        <small class="text-muted">© 2026 Gas & Cylinder Management System. All rights reserved.</small>
                    </div>
                </div>
            </div>

            <!-- Background Image Side (8 columns) -->
            <div class="col-lg-8 bg-image d-flex align-items-end p-5" style="background: linear-gradient(135deg, #1e3a8a 0%, #0f172a 100%);">
                <div class="position-relative z-index-1 w-100 text-white">
                    <h1 class="welcome-text-large fw-bolder text-white">Gas & Cylinder<br>Distribution ERP</h1>
                    <p class="welcome-text-lead text-light">Complete Industrial Gas & LPG Cylinder Management, Multi-State Stock Tracking & Atomic Running Ledger Accounting</p>
                    
                    <div class="d-flex gap-3 mt-5">
                        <div class="stats-box bg-white bg-opacity-10 p-3 rounded text-center" style="min-width: 120px;">
                            <h3 class="text-white fw-bold mb-0">Multi-State</h3>
                            <p class="text-light mb-0 fs-12">Inventory Tracking</p>
                        </div>
                        <div class="stats-box bg-white bg-opacity-10 p-3 rounded text-center" style="min-width: 120px;">
                            <h3 class="text-white fw-bold mb-0">B2B & B2C</h3>
                            <p class="text-light mb-0 fs-12">Dual Workflows</p>
                        </div>
                        <div class="stats-box bg-white bg-opacity-10 p-3 rounded text-center" style="min-width: 120px;">
                            <h3 class="text-white fw-bold mb-0">Live</h3>
                            <p class="text-light mb-0 fs-12">Dynamic Register</p>
                        </div>
                    </div>    
                    
                    <!-- Decorative elements -->
                    <div class="mt-5 decorative-dots">
                        <i class="fas fa-circle" style="color: #3b82f6; font-size: 8px; margin-right: 10px;"></i>
                        <i class="fas fa-circle" style="color: #3b82f6; font-size: 12px; margin-right: 10px;"></i>
                        <i class="fas fa-circle" style="color: #3b82f6; font-size: 16px;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const icon = this.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });

        // Form validation
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            let isValid = true;
            const email = document.getElementById('email');
            const password = document.getElementById('password');
            
            // Reset validation
            email.classList.remove('is-invalid');
            password.classList.remove('is-invalid');
            
            // Email validation
            if (!email.value) {
                email.classList.add('is-invalid');
                document.getElementById('email-error').textContent = 'Email address is required';
                isValid = false;
            } else if (!/^\S+@\S+\.\S+$/.test(email.value)) {
                email.classList.add('is-invalid');
                document.getElementById('email-error').textContent = 'Please enter a valid email address';
                isValid = false;
            }
            
            // Password validation
            if (!password.value) {
                password.classList.add('is-invalid');
                document.getElementById('password-error').textContent = 'Password is required';
                isValid = false;
            } else if (password.value.length < 6) {
                password.classList.add('is-invalid');
                document.getElementById('password-error').textContent = 'Password must be at least 6 characters';
                isValid = false;
            }
            
            if (!isValid) {
                e.preventDefault();
            }
        });

        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alert = document.getElementById('message-alert');
            if (!alert.classList.contains('d-none')) {
                alert.classList.add('d-none');
            }
        }, 5000);
    </script>
</body>
</html>