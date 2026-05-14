<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión — Patepluma's Coffee</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #1A0F0A 0%, #2C1810 40%, #4A2010 70%, #6B3A2A 100%);
            display: flex; align-items: center; justify-content: center;
            position: relative; overflow: hidden;
        }
        body::before {
            content: '';
            position: absolute; inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.02'%3E%3Ccircle cx='30' cy='30' r='20'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .login-container {
            width: 100%; max-width: 420px; padding: 1rem;
            position: relative; z-index: 1;
        }
        .login-card {
            background: rgba(255,255,255,.97);
            border-radius: 20px;
            box-shadow: 0 24px 64px rgba(0,0,0,.4);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #2C1810, #6B3A2A);
            padding: 2.5rem 2rem 2rem;
            text-align: center;
        }
        .login-header img {
            width: 120px; height: 120px; border-radius: 50%;
            object-fit: cover; border: 4px solid rgba(245,222,179,.4);
            margin-bottom: 1rem;
            box-shadow: 0 8px 24px rgba(0,0,0,.3);
        }
        .login-header .brand-name {
            color: #F5DEB3; font-size: 1.4rem; font-weight: 700;
        }
        .login-header .tagline {
            color: #C8860A; font-size: .85rem; font-style: italic; margin-top: .2rem;
        }
        .login-body { padding: 2rem; }
        .form-label { font-weight: 600; font-size: .875rem; color: #2C1810; }
        .form-control {
            border: 2px solid #E8D5C0; border-radius: 10px; padding: .7rem 1rem;
            font-size: .9rem; transition: all .2s;
        }
        .form-control:focus {
            border-color: #8B4513; box-shadow: 0 0 0 .2rem rgba(139,69,19,.15);
        }
        .input-group-text {
            border: 2px solid #E8D5C0; border-right: none;
            background: #FDF9F5; color: #8B4513;
            border-radius: 10px 0 0 10px;
        }
        .input-group .form-control { border-left: none; border-radius: 0 10px 10px 0; }
        .input-group:focus-within .input-group-text { border-color: #8B4513; }
        .btn-login {
            background: linear-gradient(135deg, #8B4513, #6B3A2A);
            color: #fff; border: none; border-radius: 10px;
            padding: .75rem; font-size: .95rem; font-weight: 600;
            width: 100%; letter-spacing: .03em;
            transition: all .2s; box-shadow: 0 4px 12px rgba(139,69,19,.3);
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #6B3A2A, #4A2010);
            box-shadow: 0 6px 20px rgba(139,69,19,.4); transform: translateY(-1px);
        }
        .btn-login:active { transform: translateY(0); }
        .form-check-input:checked { background-color: #8B4513; border-color: #8B4513; }
        .login-footer {
            text-align: center; padding: 1rem 2rem 1.5rem;
            font-size: .75rem; color: #A08060;
        }
        .social-links { display: flex; gap: 1rem; justify-content: center; margin-top: .5rem; }
        .social-links a { color: #8B4513; font-size: 1.1rem; transition: transform .2s; }
        .social-links a:hover { transform: scale(1.2); }
        .divider { border: none; border-top: 1px solid #E8D5C0; margin: 1rem 0; }
    </style>
</head>
<body>
<div class="login-container">
    <div class="login-card">
        <div class="login-header">
            <img src="{{ asset('images/logo.jpg') }}" alt="Patepluma's Coffee"
                 onerror="this.src='https://placehold.co/120x120/2C1810/F5DEB3?text=PC'">
            <div class="brand-name">Patepluma's Coffee</div>
            <div class="tagline">Hecho con amor</div>
        </div>

        <div class="login-body">
            <h5 class="mb-1" style="color:#2C1810;font-weight:700">Bienvenido</h5>
            <p class="text-muted mb-4" style="font-size:.85rem">Ingresa tus credenciales para continuar</p>

            @if($errors->any())
            <div class="alert alert-danger py-2 px-3" style="font-size:.85rem;border-radius:10px">
                <i class="bi bi-exclamation-circle me-1"></i>
                {{ $errors->first() }}
            </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Correo Electrónico</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" placeholder="tu@correo.com" autofocus required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Contraseña</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="passwordField"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="••••••••" required>
                        <button class="btn" type="button" id="togglePass"
                                style="border:2px solid #E8D5C0;border-left:none;border-radius:0 10px 10px 0;color:#8B4513">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember" style="font-size:.85rem;color:#5a4030">
                            Recordarme
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Iniciar Sesión
                </button>
            </form>
        </div>

        <div class="login-footer">
            <hr class="divider">
            <div>📞 9224-4801</div>
            <div class="social-links mt-2">
                <a href="#" title="Facebook"><i class="bi bi-facebook"></i></a>
                <a href="#" title="Instagram"><i class="bi bi-instagram"></i></a>
                <a href="#" title="TikTok"><i class="bi bi-tiktok"></i></a>
            </div>
            <div class="mt-2" style="font-size:.7rem;color:#C0A080">
                &copy; {{ date('Y') }} Patepluma's Coffee · v1.0
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('togglePass').addEventListener('click', function() {
    const f = document.getElementById('passwordField');
    const i = document.getElementById('eyeIcon');
    f.type = f.type === 'password' ? 'text' : 'password';
    i.className = f.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
});
</script>
</body>
</html>
