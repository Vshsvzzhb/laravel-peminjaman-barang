<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-BORROW</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background-image: url('{{ asset("assets/img/gojo.jpeg") }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', sans-serif;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            text-align: center;
            color: white;
        }

        .logo-laravel {
            width: 60px;
            margin-bottom: 20px;
            opacity: 0.8;
        }

        h2 { font-weight: 700; letter-spacing: 2px; margin-bottom: 5px; }
        p { font-size: 0.9rem; opacity: 0.8; margin-bottom: 30px; }

        .form-label { display: block; text-align: left; font-size: 0.85rem; font-weight: 600; margin-bottom: 5px; }
        
        .form-control {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 10px;
            color: white;
            padding: 10px 15px;
            margin-bottom: 20px;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.25);
            border-color: #fff;
            color: white;
            box-shadow: none;
        }

        .form-control::placeholder { color: rgba(255, 255, 255, 0.6); }

        .btn-login {
            background: #838288; 
            border: none;
            border-radius: 10px;
            padding: 10px;
            width: 100%;
            font-weight: 700;
            color: rgb(105, 101, 101);
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-login:hover { background: #3e3e74; transform: translateY(-2px); }

        .forgot-link { color: #8a93a2; text-decoration: none; font-size: 0.8rem; float: right; }
        .forgot-link:hover { color: rgb(78, 76, 76); }

        .footer-text { margin-top: 30px; font-size: 0.75rem; opacity: 0.6; }

        
        .invalid-feedback { color: #ff6b6b; text-align: left; margin-top: -15px; margin-bottom: 15px; display: block; font-size: 0.75rem; }
    </style>
</head>
<body>

    <div class="glass-card">
        <img src="https://upload.wikimedia.org/wikipedia/commons/9/9a/Laravel.svg" class="logo-laravel" alt="Logo">

        <h2>E-BORROW</h2>
        <p>Silakan login ke akun Anda</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="name@gmail.com" value="{{ old('email') }}" required autofocus>
            @error('email') <span class="invalid-feedback">{{ $message }}</span> @enderror

            <div style="overflow: hidden;">
                <label class="form-label" style="float: left;">Password</label>
                <a href="{{ route('password.request') }}" class="forgot-link">Lupa Password?</a>
            </div>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            @error('password') <span class="invalid-feedback">{{ $message }}</span> @enderror

            <div class="form-check text-start mb-3" style="font-size: 0.85rem;">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Ingat saya di perangkat ini</label>
            </div>

            <button type="submit" class="btn btn-login">LOG IN</button>
        </form>

        <div class="footer-text">
            © 2026 E-Borrow Inventory System
        </div>
    </div>

</body>
</html>