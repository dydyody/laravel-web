<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>PopMart | Login</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --pop-red: #c51939;
            --pop-navy: #1e1e2d;
            --bg-light: #f8fafc;
        }

        body {
            background-color: var(--bg-light);
            font-family: 'Plus Jakarta Sans', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .login-card {
            background: white;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 420px;
            border: 1px solid rgba(0,0,0,0.02);
        }

        .login-header {
            text-align: center;
            margin-bottom: 35px;
        }

        .login-header img {
            width: 140px;
            margin-bottom: 20px;
        }

        .login-header h1 {
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--pop-navy);
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .login-header p {
            color: #64748b;
            font-size: 0.9rem;
        }

        .form-label {
            font-weight: 700;
            font-size: 0.85rem;
            color: var(--pop-navy);
            margin-bottom: 8px;
            display: block;
        }

        .form-control {
            padding: 12px 16px;
            border-radius: 12px;
            border: 1.5px solid #e2e8f0;
            font-size: 0.95rem;
            transition: 0.3s;
        }

        .form-control:focus {
            border-color: var(--pop-red);
            box-shadow: 0 0 0 4px rgba(197, 25, 57, 0.1);
            outline: none;
        }

        .btn-login {
            background-color: var(--pop-red);
            color: white;
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            margin-top: 20px;
            transition: 0.3s;
            box-shadow: 0 8px 15px rgba(197, 25, 57, 0.2);
        }

        .btn-login:hover {
            background-color: #a0142e;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(197, 25, 57, 0.3);
            color: white;
        }

        .alert-danger {
            border-radius: 12px;
            font-size: 0.85rem;
            border: none;
            background-color: #fff1f2;
            color: #e11d48;
            padding: 12px;
            margin-bottom: 20px;
        }

        .footer-text {
            text-align: center;
            margin-top: 25px;
            font-size: 0.85rem;
            color: #94a3b8;
        }

        .footer-text a {
            color: var(--pop-red);
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <img src="{{ asset('images/logotoko.png') }}" alt="PopMart Logo">
                <h1>Hallo!</h1>
                <p>Log in to proceed</p>
            </div>

            @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('login.process') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-group">
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                        id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="name@example.com">
                    </div>
                    @error('email')
                        <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                    id="password" name="password" required placeholder="••••••••">
                    @error('password')
                        <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn-login">
                    Log In <i class="bi bi-arrow-right ms-2"></i>
                </button>
                <div class="footer-text">
                    Don't have an account?
                    <a href="{{ route('register') }}">Register</a>
                </div>
            </form>

            <div class="footer-text">
                &copy; 2026 PopMart Management System. <br>
                Need help? <a href="#">Contact IT Support</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>