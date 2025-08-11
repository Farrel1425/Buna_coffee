<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar Akun Pembeli - Buna Coffee</title>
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

        .register-container {
            width: 100%;
            max-width: 500px;
            background: var(--bg-card);
            border-radius: 20px;
            box-shadow: var(--shadow-hover);
            overflow: hidden;
            position: relative;
            z-index: 1;
            animation: slideUp 0.8s ease;
            max-height: 90vh;
            overflow-y: auto;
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

        .register-header {
            background: var(--coffee-gradient);
            padding: 2rem 2rem 1.5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .register-header::before {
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

        .register-logo {
            font-size: 2.2rem;
            color: white;
            margin-bottom: 0.5rem;
            animation: bounce 2s ease-in-out infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
        }

        .register-title {
            color: white;
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 0.3rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .register-subtitle {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.9rem;
            font-weight: 400;
        }

        .register-form {
            padding: 2rem 2rem 1.5rem;
        }

        .alert {
            border-radius: var(--border-radius);
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
            border: none;
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
            font-weight: 500;
            font-size: 0.85rem;
            line-height: 1.4;
        }

        .alert-danger {
            background: linear-gradient(135deg, var(--danger-color) 0%, var(--danger-hover) 100%);
            color: white;
        }

        .alert i {
            font-size: 1rem;
            margin-top: 0.1rem;
            flex-shrink: 0;
        }

        .alert ul {
            margin: 0;
            padding-left: 1rem;
            list-style-type: disc;
        }

        .alert li {
            margin-bottom: 0.25rem;
        }

        .form-section {
            margin-bottom: 1.5rem;
        }

        .section-title {
            color: var(--primary-brown);
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            border-bottom: 1px solid var(--coffee-light);
            padding-bottom: 0.5rem;
        }

        .section-title i {
            font-size: 1rem;
            color: var(--secondary-brown);
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: var(--text-primary);
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .form-control {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 2px solid rgba(139, 69, 19, 0.2);
            border-radius: 10px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: var(--bg-card);
            color: var(--text-primary);
            resize: vertical;
            min-height: 45px;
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
            left: 0.8rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
            font-size: 0.9rem;
            z-index: 2;
        }

        .form-control.with-icon {
            padding-left: 2.5rem;
        }

        .password-toggle {
            position: absolute;
            right: 0.8rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
            cursor: pointer;
            font-size: 0.9rem;
            transition: color 0.3s ease;
            z-index: 2;
        }

        .password-toggle:hover {
            color: var(--primary-brown);
        }

        .password-strength {
            margin-top: 0.5rem;
            display: flex;
            gap: 0.25rem;
        }

        .strength-bar {
            height: 3px;
            flex: 1;
            background: #e5e7eb;
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        .strength-bar.active {
            background: var(--primary-brown);
        }

        .strength-text {
            font-size: 0.75rem;
            color: var(--text-secondary);
            margin-top: 0.25rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .btn-register {
            width: 100%;
            background: var(--coffee-gradient);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 1rem 1.5rem;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: var(--shadow-soft);
            margin: 1.5rem 0 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-register:hover {
            background: linear-gradient(135deg, var(--dark-brown) 0%, var(--primary-brown) 100%);
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
        }

        .btn-register:active {
            transform: translateY(0);
        }

        .login-link-section {
            text-align: center;
            padding-top: 1rem;
            border-top: 2px solid var(--coffee-light);
        }

        .login-text {
            color: var(--text-secondary);
            font-size: 0.85rem;
            margin-bottom: 0.75rem;
        }

        .login-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--primary-brown);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .login-link:hover {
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
        }

        .form-control.is-invalid {
            border-color: var(--danger-color);
        }

        .error-message {
            color: var(--danger-color);
            font-size: 0.75rem;
            margin-top: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .error-message i {
            font-size: 0.7rem;
        }

        /* Custom scrollbar for container */
        .register-container::-webkit-scrollbar {
            width: 6px;
        }

        .register-container::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .register-container::-webkit-scrollbar-thumb {
            background: var(--primary-brown);
            border-radius: 3px;
        }

        .register-container::-webkit-scrollbar-thumb:hover {
            background: var(--dark-brown);
        }

        /* Responsive Design */
        @media (max-width: 480px) {
            body {
                padding: 1rem;
            }

            .register-container {
                max-width: 100%;
                border-radius: 16px;
                max-height: 95vh;
            }

            .register-header {
                padding: 1.5rem 1.5rem 1.25rem;
            }

            .register-title {
                font-size: 1.4rem;
            }

            .register-logo {
                font-size: 1.8rem;
            }

            .register-form {
                padding: 1.5rem 1.5rem 1.25rem;
            }

            .form-control {
                padding: 0.7rem 0.85rem;
                font-size: 0.9rem;
            }

            .form-control.with-icon {
                padding-left: 2.25rem;
            }

            .btn-register {
                padding: 0.85rem 1.25rem;
                font-size: 0.95rem;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .section-title {
                font-size: 0.9rem;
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
    <div class="register-container">
        <div class="register-header">
            <div class="register-logo">
                <i class="fas fa-coffee"></i>
            </div>
            <h1 class="register-title">Buna Coffee</h1>
            <p class="register-subtitle">Isi data di bawah untuk membuat akun pembeli ☕</p>
        </div>

        <div class="register-form">
            <!-- Error Messages -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    <div>
                        <strong>Terjadi kesalahan:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('register.pembeli.store') }}" id="registerForm">
                @csrf

                <!-- Personal Information Section -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-user"></i>
                        Informasi Personal
                    </div>

                    <div class="form-group">
                        <label for="nama" class="form-label">Nama Lengkap</label>
                        <div class="input-icon-wrapper">
                            <i class="fas fa-user input-icon"></i>
                            <input id="nama" name="nama" type="text"
                                   value="{{ old('nama') }}"
                                   class="form-control with-icon @error('nama') is-invalid @enderror"
                                   placeholder="Masukkan nama lengkap Anda"
                                   required autofocus>
                        </div>
                        @error('nama')
                            <div class="error-message">
                                <i class="fas fa-exclamation-triangle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="alamat" class="form-label">Alamat Lengkap</label>
                        <div class="input-icon-wrapper">
                            <i class="fas fa-map-marker-alt input-icon"></i>
                            <textarea id="alamat" name="alamat" rows="3"
                                      class="form-control with-icon @error('alamat') is-invalid @enderror"
                                      placeholder="Masukkan alamat lengkap Anda">{{ old('alamat') }}</textarea>
                        </div>
                        @error('alamat')
                            <div class="error-message">
                                <i class="fas fa-exclamation-triangle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="no_hp" class="form-label">Nomor HP</label>
                        <div class="input-icon-wrapper">
                            <i class="fas fa-phone input-icon"></i>
                            <input id="no_hp" type="text" name="no_hp"
                                   value="{{ old('no_hp') }}"
                                   class="form-control with-icon @error('no_hp') is-invalid @enderror"
                                   placeholder="Masukkan nomor HP Anda">
                        </div>
                        @error('no_hp')
                            <div class="error-message">
                                <i class="fas fa-exclamation-triangle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <!-- Account Information Section -->
                <div class="form-section">
                    <div class="section-title">
                        <i class="fas fa-key"></i>
                        Informasi Akun
                    </div>

                    <div class="form-group">
                        <label for="username" class="form-label">Username</label>
                        <div class="input-icon-wrapper">
                            <i class="fas fa-at input-icon"></i>
                            <input id="username" name="username" type="text"
                                   value="{{ old('username') }}"
                                   class="form-control with-icon @error('username') is-invalid @enderror"
                                   placeholder="Pilih username unik Anda"
                                   required>
                        </div>
                        @error('username')
                            <div class="error-message">
                                <i class="fas fa-exclamation-triangle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-lock input-icon"></i>
                                <input id="password" name="password" type="password"
                                       class="form-control with-icon @error('password') is-invalid @enderror"
                                       placeholder="Buat password yang kuat"
                                       required>
                                <i class="fas fa-eye password-toggle" id="togglePassword1"></i>
                            </div>
                            <div class="password-strength" id="passwordStrength">
                                <div class="strength-bar"></div>
                                <div class="strength-bar"></div>
                                <div class="strength-bar"></div>
                                <div class="strength-bar"></div>
                            </div>
                            <div class="strength-text" id="strengthText">Minimal 8 karakter</div>
                            @error('password')
                                <div class="error-message">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                            <div class="input-icon-wrapper">
                                <i class="fas fa-lock input-icon"></i>
                                <input id="password_confirmation" name="password_confirmation" type="password"
                                       class="form-control with-icon"
                                       placeholder="Ulangi password Anda"
                                       required>
                                <i class="fas fa-eye password-toggle" id="togglePassword2"></i>
                            </div>
                            <div class="strength-text" id="confirmText">Password harus sama</div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-register" id="registerBtn">
                    <i class="fas fa-user-plus"></i>
                    Daftar Sekarang
                </button>
            </form>

            <!-- Link Login -->
            <div class="login-link-section">
                <p class="login-text">Sudah punya akun?</p>
                <a href="{{ route('login') }}" class="login-link">
                    <i class="fas fa-sign-in-alt"></i>
                    Masuk ke Akun Anda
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
            $('#togglePassword1, #togglePassword2').on('click', function() {
                const targetId = $(this).attr('id') === 'togglePassword1' ? '#password' : '#password_confirmation';
                const passwordInput = $(targetId);
                const type = passwordInput.attr('type') === 'password' ? 'text' : 'password';
                passwordInput.attr('type', type);

                // Toggle icon
                $(this).removeClass('fa-eye fa-eye-slash');
                $(this).addClass(type === 'password' ? 'fa-eye' : 'fa-eye-slash');
            });

            // Password strength indicator
            $('#password').on('input', function() {
                const password = $(this).val();
                let strength = 0;
                let text = 'Minimal 8 karakter';

                if (password.length >= 8) strength++;
                if (password.match(/[a-z]/)) strength++;
                if (password.match(/[A-Z]/)) strength++;
                if (password.match(/[0-9]/)) strength++;
                if (password.match(/[^a-zA-Z0-9]/)) strength++;

                // Update strength bars
                $('.strength-bar').removeClass('active');
                for (let i = 0; i < Math.min(strength, 4); i++) {
                    $('.strength-bar').eq(i).addClass('active');
                }

                // Update text
                switch (strength) {
                    case 0:
                    case 1:
                        text = 'Password terlalu lemah';
                        break;
                    case 2:
                        text = 'Password lemah';
                        break;
                    case 3:
                        text = 'Password sedang';
                        break;
                    case 4:
                        text = 'Password kuat';
                        break;
                    case 5:
                        text = 'Password sangat kuat';
                        break;
                }

                $('#strengthText').text(text);
            });

            // Password confirmation check
            $('#password_confirmation').on('input', function() {
                const password = $('#password').val();
                const confirmPassword = $(this).val();
                const $confirmText = $('#confirmText');

                if (confirmPassword === '') {
                    $confirmText.text('Password harus sama');
                    $(this).removeClass('is-valid is-invalid');
                } else if (password === confirmPassword) {
                    $confirmText.text('Password cocok ✓');
                    $(this).removeClass('is-invalid').addClass('is-valid');
                } else {
                    $confirmText.text('Password tidak cocok');
                    $(this).removeClass('is-valid').addClass('is-invalid');
                }
            });

            // Form validation
            $('#registerForm').on('submit', function(e) {
                const nama = $('#nama').val().trim();
                const username = $('#username').val().trim();
                const password = $('#password').val();
                const passwordConfirmation = $('#password_confirmation').val();

                // Reset previous validation states
                $('.form-control').removeClass('is-valid is-invalid');

                let hasError = false;

                // Validate nama
                if (!nama) {
                    $('#nama').addClass('is-invalid');
                    toastr.error('Nama lengkap harus diisi', 'Error Validasi');
                    hasError = true;
                } else if (nama.length < 2) {
                    $('#nama').addClass('is-invalid');
                    toastr.error('Nama minimal 2 karakter', 'Error Validasi');
                    hasError = true;
                } else {
                    $('#nama').addClass('is-valid');
                }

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
                } else if (password.length < 8) {
                    $('#password').addClass('is-invalid');
                    toastr.error('Password minimal 8 karakter', 'Error Validasi');
                    hasError = true;
                } else {
                    $('#password').addClass('is-valid');
                }

                // Validate password confirmation
                if (!passwordConfirmation) {
                    $('#password_confirmation').addClass('is-invalid');
                    toastr.error('Konfirmasi password harus diisi', 'Error Validasi');
                    hasError = true;
                } else if (password !== passwordConfirmation) {
                    $('#password_confirmation').addClass('is-invalid');
                    toastr.error('Konfirmasi password tidak cocok', 'Error Validasi');
                    hasError = true;
                } else {
                    $('#password_confirmation').addClass('is-valid');
                }

                if (hasError) {
                    e.preventDefault();
                    return false;
                }

                // Add loading state
                const $registerBtn = $('#registerBtn');
                $registerBtn.addClass('btn-loading');
                const originalHTML = $registerBtn.html();
                $registerBtn.html('<span class="loading-spinner"></span> Sedang Mendaftar...');
                $registerBtn.prop('disabled', true);

                // Show processing toast
                toastr.info('Sedang memproses pendaftaran...', 'Mohon Tunggu');

                return true;
            });

            // Real-time validation feedback
            $('input[required]').on('input', function() {
                const $input = $(this);
                const value = $input.val().trim();
                const fieldName = $input.attr('name');

                $input.removeClass('is-valid is-invalid');

                if (fieldName === 'nama' && value.length >= 2) {
                    $input.addClass('is-valid');
                } else if (fieldName === 'username' && value.length >= 3) {
                    $input.addClass('is-valid');
                } else if (fieldName === 'password' && value.length >= 8) {
                    $input.addClass('is-valid');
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
                toastr.info('Selamat datang! Mari bergabung dengan Buna Coffee ☕', 'Halo!');
            }, 500);
        });
    </script>
</body>
</html>
