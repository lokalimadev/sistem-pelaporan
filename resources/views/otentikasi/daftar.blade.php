<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - SIPP Bojonegoro</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        /* ===== LIGHT PREMIUM VIBRANT THEME ===== */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --glass-bg: rgba(255, 255, 255, 0.7);
            --glass-border: rgba(255, 255, 255, 0.8);
            --text-primary: #1C1C1E;
            --text-secondary: #6C6C70;
            --input-bg: rgba(255, 255, 255, 0.9);
            --input-border: rgba(0, 0, 0, 0.1);
            --primary-accent: #007AFF;
            --radius-xl: 32px;
            --radius-lg: 20px;
            --radius-md: 14px;
        }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #F2F2F7;
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            position: relative;
        }

        /* Animated Premium Light Aurora Background */
        .bg-mesh {
            position: fixed;
            top: -50%; left: -50%; width: 200%; height: 200%;
            z-index: -1;
            background: 
                radial-gradient(circle at 30% 40%, rgba(94, 204, 255, 0.4), transparent 30%),
                radial-gradient(circle at 70% 60%, rgba(255, 148, 194, 0.3), transparent 30%),
                radial-gradient(circle at 40% 70%, rgba(142, 255, 203, 0.4), transparent 30%),
                radial-gradient(circle at 60% 40%, rgba(255, 219, 139, 0.3), transparent 30%);
            filter: blur(90px);
            animation: aurora 20s cubic-bezier(0.4, 0, 0.2, 1) infinite alternate;
        }
        @keyframes aurora {
            0% { transform: rotate(0deg) scale(1); }
            50% { transform: rotate(5deg) scale(1.05); }
            100% { transform: rotate(-5deg) scale(1.1); }
        }

        .btn-back {
            position: absolute; top: 32px; left: 32px;
            display: flex; align-items: center; gap: 8px;
            background: var(--glass-bg); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            padding: 10px 20px; border-radius: 100px; border: 1px solid var(--glass-border);
            font-size: 14px; font-weight: 700; color: var(--text-primary); text-decoration: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: 0.3s;
        }
        .btn-back:hover { background: #fff; transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.08); }

        .auth-card {
            width: 100%; max-width: 500px;
            background: var(--glass-bg); backdrop-filter: blur(40px) saturate(180%); -webkit-backdrop-filter: blur(40px) saturate(180%);
            border: 1px solid var(--glass-border); border-radius: var(--radius-xl);
            padding: 48px; box-shadow: 0 20px 50px rgba(0,0,0,0.08);
            text-align: center;
            animation: popIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        @keyframes popIn {
            0% { opacity: 0; transform: scale(0.95) translateY(20px); }
            100% { opacity: 1; transform: scale(1) translateY(0); }
        }

        .auth-logo { margin-bottom: 24px; display: inline-block; }
        .auth-logo-img { width: 64px; height: 64px; object-fit: contain; filter: drop-shadow(0 4px 10px rgba(0,0,0,0.1)); }

        .auth-title { font-size: 26px; font-weight: 900; letter-spacing: -0.5px; color: var(--text-primary); margin-bottom: 8px; }
        .auth-desc { font-size: 15px; font-weight: 500; color: var(--text-secondary); margin-bottom: 32px; line-height: 1.5; }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px; text-align: left; }
        .form-group.full { grid-column: 1 / -1; }
        
        .form-label { display: block; font-size: 12px; font-weight: 700; color: var(--text-secondary); margin-bottom: 8px; margin-left: 4px; text-transform: uppercase; letter-spacing: 0.5px; }
        .form-input {
            width: 100%; padding: 14px 18px; font-size: 14px; font-weight: 600; color: var(--text-primary);
            background: var(--input-bg); border: 1px solid var(--input-border); border-radius: var(--radius-md);
            outline: none; transition: 0.3s; box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);
        }
        .form-input::placeholder { font-weight: 500; color: rgba(0,0,0,0.3); }
        .form-input:focus { background: #fff; border-color: var(--primary-accent); box-shadow: 0 0 0 4px rgba(0,122,255,0.15); }

        .btn-submit {
            width: 100%; padding: 18px; margin-top: 12px; margin-bottom: 24px;
            background: linear-gradient(135deg, #34C759, #28A745); color: #fff;
            font-size: 16px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px;
            border: none; border-radius: var(--radius-md); cursor: pointer; transition: 0.3s;
            box-shadow: 0 10px 20px rgba(40,167,69,0.25);
        }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 15px 30px rgba(40,167,69,0.35); }

        .auth-links { font-size: 14px; font-weight: 600; color: var(--text-secondary); display: flex; flex-direction: column; gap: 12px; }
        .auth-links a { color: var(--primary-accent); text-decoration: none; font-weight: 700; }
        .auth-links a:hover { text-decoration: underline; }

        .auth-divider { display: flex; align-items: center; margin-bottom: 24px; font-size: 12px; font-weight: 700; }
        .auth-divider::before, .auth-divider::after { content: ''; flex: 1; height: 1px; background: rgba(0,0,0,0.1); }
        .auth-divider span { padding: 0 12px; color: rgba(0,0,0,0.3); letter-spacing: 1px; }

        .btn-google {
            display: flex; align-items: center; justify-content: center; gap: 12px;
            width: 100%; padding: 16px; margin-bottom: 24px;
            background: #fff; color: var(--text-primary);
            font-size: 15px; font-weight: 700; text-decoration: none;
            border: 1px solid var(--input-border); border-radius: var(--radius-md); transition: 0.3s;
            box-shadow: 0 4px 10px rgba(0,0,0,0.03);
        }
        .btn-google:hover { transform: translateY(-2px); box-shadow: 0 8px 15px rgba(0,0,0,0.06); border-color: rgba(0,0,0,0.15); }
        .btn-google svg { width: 22px; height: 22px; }

        .alert-error {
            background: rgba(255, 59, 48, 0.1); border: 1px solid rgba(255, 59, 48, 0.2);
            padding: 16px; border-radius: var(--radius-md); margin-bottom: 24px; color: #D32F2F;
            font-size: 13px; font-weight: 600; text-align: left;
        }
        .alert-error ul { margin-left: 16px; margin-top: 8px; font-weight: 500; }
    </style>
</head>
<body>

    <div class="bg-mesh"></div>

    <a href="{{ route('beranda') }}" class="btn-back">
        ← Kembali
    </a>

    <div class="auth-card">
        <div class="auth-logo">
            <img src="{{ asset('images/logo-sipp.png') }}" alt="SIPP Logo" class="auth-logo-img">
        </div>
        <h1 class="auth-title">Daftar Akun</h1>
        <p class="auth-desc">Bergabunglah untuk dapat memantau dan melacak laporan pengaduan Anda secara real-time.</p>

        @if ($errors->any())
            <div class="alert-error">
                Ada kesalahan pada input Anda:
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('daftar.proses') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="form-group full">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-input" placeholder="Nama sesuai KTP" value="{{ old('name') }}" required autofocus>
                </div>
                
                <div class="form-group full">
                    <label class="form-label">Alamat Email</label>
                    <input type="email" name="email" class="form-input" placeholder="contoh@email.com" value="{{ old('email') }}" required>
                </div>

                <div class="form-group full">
                    <label class="form-label">Nomor HP / WhatsApp</label>
                    <input type="tel" name="phone" class="form-input" placeholder="08123456789" value="{{ old('phone') }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Kata Sandi</label>
                    <input type="password" name="password" class="form-input" placeholder="Min. 8 karakter" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Konfirmasi Sandi</label>
                    <input type="password" name="password_confirmation" class="form-input" placeholder="Ulangi sandi" required>
                </div>
            </div>

            <button type="submit" class="btn-submit">Daftar Sekarang</button>
        </form>

        <div class="auth-divider">
            <span>ATAU</span>
        </div>

        <a href="{{ route('google.redirect') }}" class="btn-google">
            <svg viewBox="0 0 24 24">
                <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
            </svg>
            Daftar dengan Google
        </a>

        <div class="auth-links">
            <div>Sudah memiliki akun? <a href="{{ route('login') }}">Masuk di sini</a></div>
        </div>
    </div>

</body>
</html>
