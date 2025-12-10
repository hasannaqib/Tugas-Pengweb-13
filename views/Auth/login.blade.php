<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-Commerce</title>

    <style>
        :root{--bg-900:#0b0f17;--bg-800:#0f1724;--neon:#00c2ff;--neon-2:#3dd3ff;--muted:#9aa6b2}
        html,body{height:100%;margin:0;font-family:Inter,Segoe UI,Roboto,Arial;background:linear-gradient(180deg,var(--bg-900),#071026);color:#e6eef6}

        .card{background:linear-gradient(180deg,rgba(255,255,255,0.02),transparent);width:420px;border-radius:14px;padding:28px;box-shadow:0 18px 40px rgba(2,6,23,0.7);border:1px solid rgba(255,255,255,0.02)}
        .container-center{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
        h2{margin:0 0 10px;font-size:22px}
        label{font-weight:700;color:var(--muted);display:block;margin-top:10px}
        input{width:100%;padding:10px;border-radius:8px;background:transparent;border:1px solid rgba(255,255,255,0.04);color:#e6eef6;margin-top:6px}
        input:focus{outline:none;box-shadow:0 8px 30px rgba(0,194,255,0.06);border-color:var(--neon)}
        button{width:100%;padding:10px;border-radius:8px;border:none;background:linear-gradient(90deg,var(--neon),var(--neon-2));color:#071426;font-weight:800;margin-top:14px}
        .register-link{margin-top:12px;text-align:center;color:var(--muted)}
        .alert{padding:10px;border-radius:8px;margin-bottom:10px}
        .alert.error{background:#3b1111;color:#ffb4b4}
        .alert.success{background:#102a18;color:#b7ffc9}
    </style>
</head>
<body>

<div class="container-center">
    <div class="card">
        <h2>Login</h2>

        @if(session('error'))
        <div class="alert error">{{ session('error') }}</div>
        @endif

        @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
        @endif

        <form action="/login" method="POST">
            @csrf

            <label>Email</label>
            <input type="email" name="email" placeholder="Masukkan email..." required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password..." required>

            <button type="submit">Login</button>
        </form>

        <div class="register-link">
            Belum punya akun? <a href="/register" style="color:var(--neon)">Daftar di sini</a>
        </div>
    </div>
</div>

</body>
</html>