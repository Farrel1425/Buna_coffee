<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Buna Coffee</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
    <style>
        :root {
            --primary-brown: #8B4513;
            --secondary-brown: #A0522D;
            --light-brown: #DEB887;
            --cream: #F5F5DC;
            --dark-brown: #654321;
            --coffee-gradient: linear-gradient(135deg, #8B4513 0%, #A0522D 100%);
            --danger-color: #ef4444;
            --danger-hover: #dc2626;
            --success-color: #8B4513;
            --success-hover: #8B4513;
            --text-primary: #2d1810;
            --text-secondary: #6b4423;
            --bg-card: #ffffff;
            --shadow-soft: 0 4px 15px rgba(139, 69, 19, 0.08);
            --shadow-hover: 0 8px 25px rgba(139, 69, 19, 0.15);
            --border-radius: 12px;
            --coffee-light: rgba(139, 69, 19, 0.08);
            --cart-gradient: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 100vh;
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            position: relative;
            overflow-x: hidden;
        }

        /* Background Animation */
        body::before {
            content: '';
            position: fixed;
            top: -50px;
            left: -50px;
            width: 200px;
            height: 200px;
            background: rgba(139, 69, 19, 0.05);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite;
            z-index: 0;
        }

        body::after {
            content: '';
            position: fixed;
            bottom: -100px;
            right: -100px;
            width: 300px;
            height: 300px;
            background: rgba(139, 69, 19, 0.03);
            border-radius: 50%;
            animation: float 10s ease-in-out infinite reverse;
            z-index: 0;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px) rotate(0deg) scale(1);
            }
            50% {
                transform: translateY(-30px) rotate(180deg) scale(1.1);
            }
        }

        .login-container {
            width: 100%;
            max-width: 450px;
            background: var(--bg-card);
            border-radius: 20px;
            box-shadow: var(--shadow-hover);
            overflow: hidden;
            position: relative;
            z-index: 1;
            animation: slideUp 0.8s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .login-header {
            background: var(--coffee-gradient);
            padding: 2.5rem 2rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .login-header::before {
            content: '';
            position: absolute;
            top: -20px;
            right: -20px;
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: pulse 3s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                opacity: 0.7;
            }
            50% {
                transform: scale(1.2);
                opacity: 0.3;
            }
        }

        .login-logo {
            font-size: 2.5rem;
            color: white;
            margin-bottom: 0.5rem;
            animation: bounce 2s ease-in-out infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
        }

        .login-title {
            color: white;
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .login-subtitle {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.95rem;
            font-weight: 400;
        }

        .login-form {
            padding: 2.5rem 2rem 2rem;
        }

        .alert {
            border-radius: var(--border-radius);
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            border: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .alert-success {
            background: linear-gradient(135deg, var(--success-color) 0%, var(--success-hover) 100%);
            color: white;
        }

        .alert-danger {
            background: linear-gradient(135deg, var(--danger-color) 0%, var(--danger-hover) 100%);
            color: white;
        }

        .alert i {
            font-size: 1rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: var(--text-primary);
            font-size: 0.95rem;
            margin-bottom: 0.5rem;
        }

        .form-control {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid rgba(139, 69, 19, 0.2);
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: var(--bg-card);
            color: var(--text-primary);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-brown);
            box-shadow: 0 0 0 3px rgba(139, 69, 19, 0.1);
            transform: translateY(-1px);
        }

        .form-control::placeholder {
            color: var(--text-secondary);
            opacity: 0.7;
        }

        .input-icon-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 0.875rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
            font-size: 1rem;
            z-index: 2;
        }

        .form-control.with-icon {
            padding-left: 2.75rem;
        }

        .password-toggle {
            position: absolute;
            right: 0.875rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
            cursor: pointer;
            font-size: 1rem;
            transition: color 0.3s ease;
            z-index: 2;
        }

        .password-toggle:hover {
            color: var(--primary-brown);
        }

        .error-message {
            color: var(--danger-color);
            font-size: 0.8rem;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .error-message i {
            font-size: 0.75rem;
        }

        .btn-login {
            width: 100%;
            background: var(--coffee-gradient);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 1rem 1.5rem;
            font-size: 1.05rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-soft);
            margin-top: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, var(--dark-brown) 0%, var(--primary-brown) 100%);
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .register-link-section {
            margin-top: 2rem;
            text-align: center;
            padding-top: 1.5rem;
            border-top: 2px solid var(--coffee-light);
        }

        .register-text {
            color: var(--text-secondary);
            font-size: 0.9rem;
            margin-bottom: 0.75rem;
        }

        .register-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--primary-brown);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .register-link:hover {
            background: var(--coffee-light);
            color: var(--dark-brown);
            text-decoration: none;
            transform: translateY(-1px);
        }

        /* Loading states */
        .btn-loading {
            opacity: 0.7;
            pointer-events: none;
        }

        .loading-spinner {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Form validation states */
        .form-control.is-valid {
            border-color: var(--success-color);
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%2310b981' d='m2.3 6.73.94-.94 2.66-2.66-.94-.94L2.66 4.49l-.94-.94-.94.94z'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 16px;
            padding-right: 2.5rem;
        }

        .form-control.is-invalid {
            border-color: var(--danger-color);
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23ef4444'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath d='m5.8 4.6.4.4.4-.4M5.8 7.4l.4-.4.4.4'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 16px;
            padding-right: 2.5rem;
        }

        /* Responsive Design */
        @media (max-width: 480px) {
            body {
                padding: 1rem;
            }

            .login-container {
                max-width: 100%;
                border-radius: 16px;
            }

            .login-header {
                padding: 2rem 1.5rem 1.5rem;
            }

            .login-title {
                font-size: 1.6rem;
            }

            .login-logo {
                font-size: 2rem;
            }

            .login-form {
                padding: 2rem 1.5rem 1.5rem;
            }

            .form-control {
                padding: 0.75rem 0.875rem;
                font-size: 0.95rem;
            }

            .form-control.with-icon {
                padding-left: 2.5rem;
            }

            .btn-login {
                padding: 0.875rem 1.25rem;
                font-size: 1rem;
            }
        }

        /* Toastr customization */
        .toast-success {
            background-color: var(--success-color) !important;
        }

        .toast-error {
            background-color: var(--danger-color) !important;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <div class="login-logo">
                <i class="fas fa-coffee"></i>
            </div>
            <h1 class="login-title">Buna Coffee</h1>
            <p class="login-subtitle">Silakan login untuk menikmati layanan kami</p>
        </div>

        <div class="login-form">
            <!-- Status Session -->
            @if (session('status'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf

                <!-- Username -->
                <div class="form-group">
                    <label for="username" class="form-label">Username</label>
                    <div class="input-icon-wrapper">
                        <i class="fas fa-user input-icon"></i>
                        <input id="username" name="username" type="text"
                               value="{{ old('username') }}"
                               class="form-control with-icon @error('username') is-invalid @enderror"
                               placeholder="Masukkan username Anda"
                               required autofocus>
                    </div>
                    @error('username')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-icon-wrapper">
                        <i class="fas fa-lock input-icon"></i>
                        <input id="password" name="password" type="password"
                               class="form-control with-icon @error('password') is-invalid @enderror"
                               placeholder="Masukkan password Anda"
                               required>
                        <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                    </div>
                    @error('password')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Tombol Login -->
                <button type="submit" class="btn-login" id="loginBtn">
                    <i class="fas fa-sign-in-alt"></i>
                    Masuk
                </button>
            </form>

            <!-- Link Register -->
            <div class="register-link-section">
                <p class="register-text">Belum punya akun?</p>
                <a href="{{ route('register.pembeli') }}" class="register-link">
                    <i class="fas fa-user-plus"></i>
                    Daftar sebagai Pembeli
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        // Configure toastr
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "timeOut": "3000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        };

        $(document).ready(function() {
            // Password toggle functionality
            $('#togglePassword').on('click', function() {
                const passwordInput = $('#password');
                const type = passwordInput.attr('type') === 'password' ? 'text' : 'password';
                passwordInput.attr('type', type);

                // Toggle icon
                $(this).removeClass('fa-eye fa-eye-slash');
                $(this).addClass(type === 'password' ? 'fa-eye' : 'fa-eye-slash');
            });

            // Form validation
            $('#loginForm').on('submit', function(e) {
                const username = $('#username').val().trim();
                const password = $('#password').val();

                // Reset previous validation states
                $('.form-control').removeClass('is-valid is-invalid');

                let hasError = false;

                // Validate username
                if (!username) {
                    $('#username').addClass('is-invalid');
                    toastr.error('Username harus diisi', 'Error Validasi');
                    hasError = true;
                } else if (username.length < 3) {
                    $('#username').addClass('is-invalid');
                    toastr.error('Username minimal 3 karakter', 'Error Validasi');
                    hasError = true;
                } else {
                    $('#username').addClass('is-valid');
                }

                // Validate password
                if (!password) {
                    $('#password').addClass('is-invalid');
                    toastr.error('Password harus diisi', 'Error Validasi');
                    hasError = true;
                } else if (password.length < 6) {
                    $('#password').addClass('is-invalid');
                    toastr.error('Password minimal 6 karakter', 'Error Validasi');
                    hasError = true;
                } else {
                    $('#password').addClass('is-valid');
                }

                if (hasError) {
                    e.preventDefault();
                    return false;
                }

                // Add loading state
                const $loginBtn = $('#loginBtn');
                $loginBtn.addClass('btn-loading');
                const originalHTML = $loginBtn.html();
                $loginBtn.html('<span class="loading-spinner"></span> Sedang Masuk...');
                $loginBtn.prop('disabled', true);

                // Show processing toast
                toastr.info('Sedang memverifikasi kredensial...', 'Mohon Tunggu');

                return true;
            });

            // Real-time validation feedback
            $('#username, #password').on('input', function() {
                const $input = $(this);
                const value = $input.val().trim();
                const fieldName = $input.attr('name');

                $input.removeClass('is-valid is-invalid');

                if (fieldName === 'username') {
                    if (value.length >= 3) {
                        $input.addClass('is-valid');
                    } else if (value.length > 0) {
                        $input.addClass('is-invalid');
                    }
                } else if (fieldName === 'password') {
                    if (value.length >= 6) {
                        $input.addClass('is-valid');
                    } else if (value.length > 0) {
                        $input.addClass('is-invalid');
                    }
                }
            });

            // Add focus animations
            $('.form-control').on('focus', function() {
                $(this).parent().addClass('focused');
            }).on('blur', function() {
                $(this).parent().removeClass('focused');
            });

            // Show welcome toast on page load
            setTimeout(function() {
                toastr.info('Selamat datang di Buna Coffee!', 'Halo! ☕');
            }, 500);
        });
    </script>
</body>
</html>
