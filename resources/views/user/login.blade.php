<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Employee Login | {{ env('APP_NAME') }}</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{ url('') }}/assets/css/bootstrap.min.css">

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            margin: 0;
            height: 100vh;
            background: #f5f7fb;
        }

        .login-wrapper {
            display: flex;
            height: 100vh;
            width: 100%;
        }

        /* LEFT PANEL */
        .left-panel {
            flex: 1;
            background: linear-gradient(135deg, #0f2a44, #163d63);
            color: #fff;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .left-panel h1 {
            font-size: 40px;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .left-panel p {
            font-size: 22px;
            line-height: 1.6;
            max-width: 420px;
            opacity: 0.9;
        }

        .left-panel .trust {
            margin-top: 30px;
            font-size: 17px;
            opacity: 0.8;
        }

        /* RIGHT PANEL */
        .right-panel {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            background: #fff;
            width: 100%;
            max-width: 420px;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        .login-card h2 {
            font-size: 24px;
            margin-bottom: 6px;
            font-weight: 600;
            color: #0f2a44;
        }

        .login-card span {
            font-size: 14px;
            color: #6b7280;
        }

        .form-group {
            margin-top: 20px;
        }

        .form-group label {
            font-size: 14px;
            margin-bottom: 6px;
            color: #374151;
        }

        .form-control {
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: #2563eb;
            box-shadow: none;
        }

        .login-btn {
            margin-top: 24px;
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: none;
            background: #2563eb;
            color: #fff;
            font-size: 15px;
            font-weight: 500;
        }

        .login-btn:hover {
            background: #1e40af;
        }

        .links {
            margin-top: 18px;
            display: flex;
            justify-content: space-between;
            font-size: 13px;
        }

        .links a {
            text-decoration: none;
            color: #2563eb;
        }

        .footer {
            margin-top: 30px;
            font-size: 12px;
            color: #9ca3af;
            text-align: center;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .left-panel {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <!-- LEFT BRAND PANEL -->
    <div class="left-panel">
        <div class=" mb-4">
                <img src="{{ url('') }}/assets/img/mmb-logo-white.png" alt="Logo" style="max-width: 220px;">
        </div>
        <h1>Built for Our People</h1>
        <p>
            One secure platform for attendance, payroll, leave management,
            and essential HR services.
        </p>
        <div class="trust">Secure • Reliable • Internal Use Only</div>
    </div>

    <!-- RIGHT LOGIN PANEL -->
    <div class="right-panel">
        <div class="login-card">

            

            <h2>Employee Login</h2>
            <span>Please sign in to continue</span>

            <form method="POST">
                @csrf

                <div class="form-group">
                    <label>Employee ID / Official Email</label>
                    <input type="text" name="email" class="form-control"
                           placeholder="Enter your employee ID or email">
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control"
                           placeholder="Enter your password">
                    @error('password')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="login-btn">Login</button>
            </form>

            <div class="links">
                <a href="#">Forgot Password?</a>
                <a href="#">Contact HR</a>
            </div>

            <div class="footer">
                © {{ date('Y') }} {{ env('APP_NAME') }}. Authorized employees only.
            </div>

        </div>
    </div>

</div>

</body>
</html>
