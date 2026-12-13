
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Masuk - HADIRSMART</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            min-height: 100vh;
            background:
                radial-gradient(circle at 20% 20%, rgba(255,255,255,.18) 0 2px, transparent 3px),
                linear-gradient(135deg, #18181B, #27272A, #DC2626);
            background-size: 24px 24px, auto;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 460px;
        }

        .brand {
            text-align: center;
            color: white;
            margin-bottom: 28px;
        }

        .brand-icon {
            width: 76px;
            height: 76px;
            background: rgba(255,255,255,.16);
            border: 1px solid rgba(255,255,255,.3);
            border-radius: 24px 8px 24px 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 38px;
            font-weight: 700;
            box-shadow: 0 10px 30px rgba(0,0,0,.15);
        }

        .brand h1 {
            font-size: 29px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .brand p {
            margin-top: 8px;
            color: #fdf2f2;
            font-size: 14px;
        }

        .login-card {
            background: #ffffff;
            border-radius: 24px 8px 24px 8px;
            border: 2px solid #FEE2E2;
            padding: 35px 36px;
            box-shadow: 10px 10px 0 rgba(220,38,38,.12),
                        0 20px 60px rgba(24,24,27,.25);
        }

        .login-title {
            margin-bottom: 25px;
        }

        .login-title h2 {
            color: #991b1b;
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .login-title p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }

        .alert-success {
            background: #fee2e2;
            color: #991b1b;
            padding: 13px 15px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 13px 15px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #991b1b;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .form-group input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #FEE2E2;
            border-radius: 11px 4px 11px 4px;
            background: #fffafd;
            font-size: 14px;
            outline: none;
            transition: .2s;
        }

        .form-group input:focus {
            border-color: #dc2626;
            background: white;
            box-shadow: 0 0 0 4px rgba(244,114,182,.16);
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 9px;
            margin: 5px 0 24px;
            color: #64748b;
            font-size: 13px;
        }

        .remember input {
            width: 16px;
            height: 16px;
            accent-color: #dc2626;
        }

        .login-button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 11px 4px 11px 4px;
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            color: white;
            font-size: 15px;
            font-weight: 800;
            cursor: pointer;
            transition: .2s;
        }

        .login-button:hover {
            background: linear-gradient(135deg, #7f1d1d, #dc2626);
            transform: translateY(-2px);
            box-shadow: 6px 6px 0 #FEE2E2;
        }

        .footer {
            text-align: center;
            color: #fdf2f2;
            font-size: 12px;
            margin-top: 24px;
        }

        @media(max-width: 480px) {
            .login-card {
                padding: 28px 22px;
            }

            .brand h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="brand">
        <div class="brand-icon">✓</div>

        <h1>HADIRSMART</h1>

        <p>Sistem Informasi Kehadiran Siswa</p>
    </div>

    <div class="login-card">

        <div class="login-title">
            <h2>Selamat Datang</h2>
            <p>Masuk menggunakan akun guru untuk melanjutkan.</p>
        </div>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.process') }}">
            @csrf

            <div class="form-group">
                <label for="email">Alamat Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <div class="remember">
                <input
                    type="checkbox"
                    name="remember"
                    id="remember"
                    value="1"
                >

                <label for="remember">Ingat saya</label>
            </div>

            <button type="submit" class="login-button">
                Masuk ke Dashboard →
            </button>

        </form>

    </div>

    <div class="footer">
        © {{ date('Y') }} HADIRSMART · Sistem Informasi Kehadiran Siswa
    </div>

</div>

</body>
</html>