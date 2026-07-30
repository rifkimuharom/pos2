<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KODENIE POS</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --bg-gradient-start: #0a1128;
            --bg-gradient-mid: #1c2541;
            --bg-gradient-end: #1e3a8a;
            --card-bg: #ffffff;
            --primary-blue: #2563eb;
            --accent-glow: rgba(37, 99, 235, 0.25);
        }

        body {
            background: linear-gradient(135deg, var(--bg-gradient-start) 0%, var(--bg-gradient-mid) 50%, var(--bg-gradient-end) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }

        .login-card {
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            background: var(--card-bg);
            overflow: hidden;
            width: 100%;
            max-width: 420px;
        }

        .login-header {
            background: transparent;
            padding: 2.5rem 2rem 1rem 2rem;
        }

        .login-icon-wrapper {
            width: 70px;
            height: 70px;
            background: #dbeafe;
            color: #1e40af;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.25rem auto;
            box-shadow: 0 4px 12px rgba(30, 64, 175, 0.15);
        }

        .form-control {
            border-radius: 12px;
            padding: 0.75rem 1rem;
            border: 1.5px solid #cbd5e1;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            background-color: #f8fafc;
        }

        .form-control:focus {
            background-color: #ffffff;
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 4px var(--accent-glow);
        }

        .btn-gradient-login {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            border: none;
            color: white;
            padding: 0.8rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.25s ease;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);
        }

        .btn-gradient-login:hover {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.4);
            color: white;
        }

        .forgot-link {
            color: #2563eb;
            font-size: 0.85rem;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .forgot-link:hover {
            color: #1e3a8a;
            text-decoration: underline;
        }

        .error-badge {
            font-size: 0.8rem;
            border-radius: 8px;
            padding: 0.35rem 0.6rem;
            margin-top: 0.4rem;
            display: inline-block;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center py-5">
    <div class="card login-card">
        
        {{-- HEADER CARD --}}
        <div class="login-header text-center">
            <div class="login-icon-wrapper">
                <i class="bi bi-shop fs-2"></i>
            </div>
            <h4 class="fw-bold text-dark mb-1">Masuk POS</h4>
            <p class="text-muted small">Silakan login untuk mengelola transaksi</p>
        </div>

        {{-- BODY CARD / FORM LOGIN --}}
        <div class="card-body px-4 pb-4">
            
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-3 small mb-3" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close small" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('auth') }}" method="POST">
                @csrf

                {{-- EMAIL INPUT --}}
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold text-secondary small">Alamat Email</label>
                    <input type="email" 
                           name="email" 
                           value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror" 
                           id="email" 
                           placeholder="nama@email.com" 
                           required 
                           autofocus>
                    @error('email')
                        <div class="badge bg-danger-subtle text-danger border border-danger-subtle error-badge">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- PASSWORD INPUT --}}
                <div class="mb-2">
                    <label for="password" class="form-label fw-semibold text-secondary small">Kata Sandi</label>
                    <input type="password" 
                           name="password" 
                           class="form-control @error('password') is-invalid @enderror" 
                           id="password" 
                           placeholder="••••••••" 
                           required>
                    @error('password')
                        <div class="badge bg-danger-subtle text-danger border border-danger-subtle error-badge">
                            <i class="bi bi-exclamation-circle me-1"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- LINK LUPA SANDI --}}
                <div class="d-flex justify-content-end mb-4">
                    <a href="{{ route('password.request') }}" class="forgot-link">
                        Lupa kata sandi?
                    </a>
                </div>
                

                {{-- SUBMIT BUTTON --}}
                <div class="d-grid">
                    <button type="submit" class="btn btn-gradient-login d-flex align-items-center justify-content-center gap-2">
                        <span>Masuk</span>
                        <i class="bi bi-box-arrow-in-right fs-5"></i>
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>