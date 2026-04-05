<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Hendra Motor</title>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&family=Bebas+Neue&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Barlow', sans-serif;
            background: #0d0d0d;
            color: #fff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-wrapper {
            width: 100%;
            max-width: 400px;
            padding: 24px;
        }

        .brand {
            text-align: center;
            margin-bottom: 36px;
        }

        .brand-logo {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 32px;
            letter-spacing: 2px;
            color: #fff;
            line-height: 1;
        }

        .brand-logo span {
            color: #e87722;
        }

        .brand-sub {
            font-size: 12px;
            color: #555;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-top: 6px;
        }

        .card {
            background: #1a1a1a;
            border: 1px solid #2a2a2a;
            border-radius: 14px;
            padding: 32px;
        }

        .card-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .card-sub {
            font-size: 13px;
            color: #555;
            margin-bottom: 28px;
        }

        .alert-error {
            background: #2a1010;
            border: 1px solid #5a1e1e;
            color: #f87171;
            border-radius: 8px;
            padding: 12px 14px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            color: #888;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            background: #111;
            border: 1px solid #2a2a2a;
            border-radius: 8px;
            padding: 12px 14px;
            font-size: 14px;
            font-family: 'Barlow', sans-serif;
            color: #fff;
            transition: border-color 0.2s;
            outline: none;
        }

        input:focus {
            border-color: #e87722;
        }

        input::placeholder {
            color: #3a3a3a;
        }

        .btn-login {
            width: 100%;
            background: #e87722;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 13px;
            font-size: 14px;
            font-weight: 700;
            font-family: 'Barlow', sans-serif;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            margin-top: 8px;
            transition: background 0.2s, transform 0.1s;
        }

        .btn-login:hover { background: #d06518; }
        .btn-login:active { transform: scale(0.98); }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            font-size: 13px;
            color: #555;
            text-decoration: none;
            transition: color 0.2s;
        }

        .back-link a:hover { color: #e87722; }
        .back-link a::before { content: '← '; }
    </style>
</head>
<body>

<div class="login-wrapper">

    <div class="brand">
        <div class="brand-logo">HENDRA <span>MOTOR</span></div>
        <div class="brand-sub">Admin Panel</div>
    </div>

    <div class="card">
        <div class="card-title">Masuk ke Dashboard</div>
        <div class="card-sub">Khusus untuk admin bengkel</div>

        <?php if($errors->any()): ?>
        <div class="alert-error">
            Email atau password salah. Silakan coba lagi.
        </div>
        <?php endif; ?>

        <form action="<?php echo e(route('admin.login.post')); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="admin@hendramotor.com"
                    value="<?php echo e(old('email')); ?>"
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
                    placeholder="••••••••"
                    required
                >
            </div>

            <button type="submit" class="btn-login">Masuk</button>
        </form>
    </div>

    <div class="back-link">
        <a href="<?php echo e(route('home')); ?>">Kembali ke halaman utama</a>
    </div>

</div>

</body>
</html>
<?php /**PATH /Users/macbook/Documents/hendra-motor/resources/views/admin/login.blade.php ENDPATH**/ ?>