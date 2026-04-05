<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin — Hendra Motor</title>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family:'Barlow',sans-serif;
            background:#111;
            min-height:100vh;
            display:flex; align-items:center; justify-content:center;
        }
        .card {
            background:#1a1a1a; border:1px solid #2a2a2a;
            border-radius:14px; padding:40px;
            width:100%; max-width:420px;
        }
        .logo { text-align:center; margin-bottom:28px; }
        .logo h1 { color:#fff; font-size:22px; font-weight:700; letter-spacing:1px; }
        .logo h1 span { color:#e87722; }
        .logo p { color:#555; font-size:13px; margin-top:4px; }
        .error {
            background:rgba(220,38,38,.12);
            border:1px solid rgba(220,38,38,.3);
            border-radius:8px; padding:10px 14px;
            color:#fca5a5; font-size:13px; margin-bottom:16px;
        }
        .form-group { margin-bottom:16px; }
        label {
            display:block; color:#aaa; font-size:12px;
            font-weight:600; letter-spacing:.5px; margin-bottom:6px;
        }
        input {
            width:100%; background:#232323; border:1px solid #333;
            border-radius:8px; padding:11px 14px; color:#fff;
            font-size:14px; font-family:'Barlow',sans-serif; outline:none;
            transition: border .2s;
        }
        input:focus { border-color:#e87722; }
        .btn {
            width:100%; background:#e87722; color:#fff; border:none;
            border-radius:8px; padding:13px; font-size:15px;
            font-weight:700; cursor:pointer; margin-top:4px;
            font-family:'Barlow',sans-serif; letter-spacing:.3px;
        }
        .btn:hover { background:#cf6918; }
        .back { text-align:center; margin-top:18px; }
        .back a { color:#555; font-size:13px; text-decoration:none; }
        .back a:hover { color:#e87722; }
    </style>
</head>
<body>
<div class="card">
    <div class="logo">
        <h1>HENDRA <span>MOTOR</span></h1>
        <p>Admin Panel — Masuk untuk mengelola data</p>
    </div>

    @if($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <form action="{{ route('admin.login.post') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>EMAIL</label>
            <input type="email" name="email"
                   value="{{ old('email') }}"
                   placeholder="admin@hendramotor.id"
                   required autofocus>
        </div>
        <div class="form-group">
            <label>PASSWORD</label>
            <input type="password" name="password"
                   placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn">Masuk ke Dashboard</button>
    </form>

    <div class="back">
        <a href="{{ url('/') }}">← Kembali ke website</a>
    </div>
</div>
</body>
</html>