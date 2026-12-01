<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - {{ setting('app_name', 'Green Top Global') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
    <style>
        body.login-body {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            font-family: 'DM Sans', sans-serif;
        }
        .login-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.04);
            padding: 40px;
            width: 100%;
            max-width: 420px;
            border: 1px solid #e2e8f0;
        }
    </style>
</head>
<body class="login-body">
    <div class="login-card">
        <div class="text-center mb-4">
            <img src="{{ media_url(setting('logo', 'uploads/settings/logo.png')) }}" alt="{{ setting('app_name', 'Green Top Global') }}" style="max-height: 52px;">
            <h4 class="mt-3 mb-1 fw-bold text-dark">Admin Sign In</h4>
            <p class="text-muted small">Enter your credentials to access the administration panel</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success py-2 px-3 small">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger py-2 px-3 small">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label-custom">Email Address</label>
                <input type="email" name="email" class="form-control-custom" value="{{ old('email', 'admin@leafcodes.in') }}" required autofocus placeholder="admin@example.com">
            </div>

            <div class="mb-3">
                <label class="form-label-custom">Password</label>
                <input type="password" name="password" class="form-control-custom" value="123456" required placeholder="••••••••">
            </div>

            <div class="d-flex align-items-center justify-content-between mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" checked>
                    <label class="form-check-label small text-muted" for="remember">Remember me</label>
                </div>
            </div>

            <button type="submit" class="btn btn-admin-primary w-100 py-2">
                Sign In to Dashboard
            </button>
        </form>

        <div class="mt-4 pt-3 text-center border-top">
            <a href="{{ route('home') }}" class="text-decoration-none small text-muted">
                &larr; Back to Green Top Global Website
            </a>
        </div>
    </div>
</body>
</html>
