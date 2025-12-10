<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Daftar Akun — Pengwebb</title>
    <style>
        :root {
            --bg-900: #0b0f17;
            --bg-800: #0f1724;
            --card: #0f1724;
            --muted: #9aa6b2;
            --neon: #00c2ff;
            --neon-2: #3dd3ff;
            --accent: #0ea5e9;
            --radius: 14px;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            margin: 0;
            font-family: Inter, Segoe UI, Roboto, Arial;
            background: linear-gradient(180deg, var(--bg-900), #071026);
            color: #e6eef6;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }

        .card {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.02), rgba(255, 255, 255, 0.01));
            padding: 32px;
            border-radius: var(--radius);
            border: 1px solid rgba(0, 194, 255, 0.06);
            box-shadow: 0 10px 30px rgba(2, 6, 23, 0.6);
        }

        h2 {
            margin: 0 0 8px;
            font-size: 24px;
            font-weight: 800;
            color: var(--neon);
        }

        .subtitle {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 20px;
        }

        label {
            display: block;
            color: var(--muted);
            font-weight: 700;
            margin-bottom: 6px;
            font-size: 13px;
        }

        input {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.03);
            background: rgba(255, 255, 255, 0.01);
            color: #e6eef6;
            margin-bottom: 14px;
            font-size: 14px;
            transition: 0.2s;
        }

        input::placeholder {
            color: rgba(255, 255, 255, 0.3);
        }

        input:focus {
            outline: none;
            border-color: rgba(0, 194, 255, 0.4);
            background: rgba(0, 194, 255, 0.04);
            box-shadow: 0 0 12px rgba(0, 194, 255, 0.1);
        }

        button {
            width: 100%;
            padding: 10px 14px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(90deg, var(--neon), var(--neon-2));
            color: #071426;
            font-weight: 800;
            font-size: 14px;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 8px 30px rgba(0, 194, 255, 0.12);
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 40px rgba(0, 194, 255, 0.18);
        }

        .login-link {
            text-align: center;
            margin-top: 16px;
            font-size: 13px;
            color: var(--muted);
        }

        .login-link a {
            color: var(--neon);
            text-decoration: none;
            font-weight: 700;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 13px;
            border-left: 3px solid;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            border-left-color: #ef4444;
            color: #fca5a5;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.1);
            border-left-color: #22c55e;
            color: #86efac;
        }

        .error-text {
            color: #fca5a5;
            font-size: 12px;
            margin-top: -8px;
            margin-bottom: 8px;
        }

        @media (max-width: 560px) {
            .card {
                padding: 24px;
            }

            h2 {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <h2>Daftar Akun</h2>
        <div class="subtitle">Buat akun baru untuk bergabung dengan Pengwebb</div>

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <div class="alert alert-error">{{ $error }}</div>
            @endforeach
        @endif

        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="/register" method="POST">
            @csrf

            <label>Nama Lengkap</label>
            <input type="text" name="name" placeholder="Masukkan nama lengkap..." value="{{ old('name') }}" required>
            @error('name')
                <div class="error-text">{{ $message }}</div>
            @enderror

            <label>Email</label>
            <input type="email" name="email" placeholder="Masukkan email..." value="{{ old('email') }}" required>
            @error('email')
                <div class="error-text">{{ $message }}</div>
            @enderror

            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password..." required>
            @error('password')
                <div class="error-text">{{ $message }}</div>
            @enderror

            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" placeholder="Ulangi password..." required>
            @error('password_confirmation')
                <div class="error-text">{{ $message }}</div>
            @enderror

            <button type="submit">Daftar</button>
        </form>

        <div class="login-link">
            Sudah punya akun? <a href="/login">Login di sini</a>
        </div>
    </div>
</div>

</body>
</html>