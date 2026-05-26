<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — CineVault</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif !important; }
        body {
            background: #0a0f0d;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .cv-card {
            background: #111a15;
            border: 1px solid #0d2018;
            border-radius: 20px;
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
        }
        .cv-logo {
            width: 48px; height: 48px;
            background: #10b981;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.25rem;
        }
        .cv-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: #ecfdf5;
            text-align: center;
            letter-spacing: -.03em;
            margin-bottom: 4px;
        }
        .cv-sub {
            font-size: 13px;
            color: #34785a;
            text-align: center;
            margin-bottom: 2rem;
        }
        .cv-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #34785a;
            margin-bottom: 5px;
        }
        .cv-input {
            background: #060c09 !important;
            border: 1px solid #0d2018 !important;
            border-radius: 10px !important;
            color: #ecfdf5 !important;
            padding: .65rem 1rem !important;
            font-size: 14px !important;
            transition: border-color .15s !important;
        }
        .cv-input:focus {
            border-color: #10b981 !important;
            box-shadow: 0 0 0 3px rgba(16,185,129,.15) !important;
            outline: none !important;
        }
        .cv-input::placeholder { color: #1a4d35 !important; }
        .cv-input.is-invalid { border-color: #f87171 !important; }
        .invalid-feedback { color: #f87171 !important; font-size: 12px !important; }
        .cv-btn {
            background: #10b981;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: .7rem;
            font-size: 14px;
            font-weight: 700;
            width: 100%;
            cursor: pointer;
            transition: background .15s;
        }
        .cv-btn:hover { background: #059669; }
        .cv-divider {
            border-color: #0d2018;
            margin: 1.5rem 0;
        }
        .cv-link {
            color: #10b981;
            text-decoration: none;
            font-weight: 600;
        }
        .cv-link:hover { color: #34d399; }
        .cv-alert {
            background: #1c0a0a;
            border: 1px solid #7f1d1d;
            border-radius: 10px;
            color: #f87171;
            font-size: 13px;
            padding: .75rem 1rem;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
    </style>
</head>
<body>
<div class="cv-card">
    <div class="cv-logo">
        <i class="bi bi-camera-reels-fill text-white" style="font-size:22px"></i>
    </div>
    <div class="cv-title">Welcome back</div>
    <div class="cv-sub">Sign in to your CineVault account</div>

    {{-- Error alert --}}
    @if($errors->any())
    <div class="cv-alert">
        <i class="bi bi-exclamation-circle-fill"></i>
        {{ $errors->first() }}
    </div>
    @endif

    <form action="/login" method="POST">
        @csrf
        <div class="mb-3">
            <div class="cv-label">Email Address</div>
            <input type="email" name="email" class="form-control cv-input @error('email') is-invalid @enderror"
                placeholder="you@email.com" value="{{ old('email') }}" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-4">
            <div class="cv-label">Password</div>
            <input type="password" name="password" class="form-control cv-input @error('password') is-invalid @enderror"
                placeholder="••••••••" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="cv-btn">
            <i class="bi bi-box-arrow-in-right me-2"></i> Sign In
        </button>
    </form>

    <hr class="cv-divider">

    <div class="text-center" style="font-size:13px;color:#34785a">
        Don't have an account?
        <a href="/register" class="cv-link">Create one</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>