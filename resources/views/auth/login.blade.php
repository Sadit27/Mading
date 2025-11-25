<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - E-Mading</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url('{{ asset('assets/img/a.jpg') }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
        }
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(25, 42, 86, 0.75) 0%, rgba(13, 27, 62, 0.85) 100%);
            z-index: 1;
        }
        .login-container {
            max-width: 900px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }
        .login-card {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            animation: slideUp 0.6s ease-out;
        }
        @keyframes slideUp {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .login-left {
            background: linear-gradient(45deg, #1a2a56, #0d1b3e);
            color: white;
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: center;
        }
        .login-right {
            background: white;
            padding: 60px 40px;
        }
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 12px 20px;
            transition: all 0.3s;
        }
        .form-control:focus {
            border-color: #d4af37;
            box-shadow: 0 0 0 0.2rem rgba(212, 175, 55, 0.25);
        }
        .btn-login {
            background: linear-gradient(45deg, #d4af37, #b8941f);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(212, 175, 55, 0.4);
        }
        .logo-icon {
            font-size: 4rem;
            margin-bottom: 20px;
            opacity: 0.9;
        }
        .welcome-text {
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 15px;
        }
        .subtitle {
            opacity: 0.9;
            margin-bottom: 30px;
        }
        .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        .feature-item i {
            margin-right: 10px;
            width: 20px;
        }
        .input-group-custom {
            position: relative;
            margin-bottom: 20px;
        }
        .input-group-custom i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            z-index: 10;
        }
        .input-group-custom .form-control {
            padding-left: 45px;
        }
        .back-link {
            color: #1a2a56;
            text-decoration: none;
            font-weight: 500;
        }
        .back-link:hover {
            color: #d4af37;
        }
        @media (max-width: 768px) {
            .login-left {
                padding: 40px 20px;
            }
            .login-right {
                padding: 40px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="login-container">
            <div class="card login-card border-0">
                <div class="row g-0">
                    <!-- Left Side - Welcome -->
                    <div class="col-lg-6 login-left">
                        <div>
                            <i class="fas fa-newspaper logo-icon"></i>
                            <h2 class="welcome-text">Selamat Datang!</h2>
                            <p class="subtitle">Masuk ke E-Mading untuk mengelola artikel dan konten sekolah</p>
                            
                            <div class="mt-4">
                                <div class="feature-item">
                                    <i class="fas fa-newspaper"></i>
                                    <span>Kelola Artikel Sekolah</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-users"></i>
                                    <span>Multi User System</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-shield-alt"></i>
                                    <span>Sistem Moderasi</span>
                                </div>
                                <div class="feature-item">
                                    <i class="fas fa-chart-bar"></i>
                                    <span>Dashboard Analytics</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Side - Login Form -->
                    <div class="col-lg-6 login-right">
                        <div class="text-center mb-4">
                            <h3 class="fw-bold text-dark">Login E-Mading</h3>
                            <p class="text-muted">Masukkan kredensial Anda untuk melanjutkan</p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif
                        
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            
                            <div class="input-group-custom">
                                <i class="fas fa-user"></i>
                                <input class="form-control" id="inputUsername" name="username" type="text" 
                                       placeholder="Masukkan username Anda" value="{{ old('username') }}" required>
                            </div>

                            <div class="input-group-custom">
                                <i class="fas fa-lock"></i>
                                <input class="form-control" id="inputPassword" name="password" type="password" 
                                       placeholder="Masukkan password Anda" required>
                            </div>

                            <div class="form-check mb-4">
                                <input class="form-check-input" id="inputRememberPassword" name="remember" type="checkbox">
                                <label class="form-check-label text-muted" for="inputRememberPassword">
                                    Ingat saya
                                </label>
                            </div>

                            <div class="d-grid mb-4">
                                <button class="btn btn-primary btn-login text-white" type="submit">
                                    <i class="fas fa-sign-in-alt me-2"></i>
                                    Masuk ke Dashboard
                                </button>
                            </div>

                            <div class="text-center">
                                <a class="back-link" href="{{ route('home') }}">
                                    <i class="fas fa-arrow-left me-1"></i>
                                    Kembali ke Halaman Utama
                                </a>
                            </div>
                        </form>

                        <!-- Demo Accounts Info -->
                        <div class="mt-4 p-3 bg-light rounded">
                            <small class="text-muted">
                                <strong>Demo Accounts:</strong><br>
                                Admin: admin / password<br>
                                Guru: guru / password<br>
                                Siswa: siswa / password
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Add some interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            // Focus effect for inputs
            const inputs = document.querySelectorAll('.form-control');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.querySelector('i').style.color = '#d4af37';
                });
                input.addEventListener('blur', function() {
                    this.parentElement.querySelector('i').style.color = '#6c757d';
                });
            });

            // Button click effect
            const loginBtn = document.querySelector('.btn-login');
            loginBtn.addEventListener('click', function() {
                this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
            });
        });
    </script>
</body>
</html>