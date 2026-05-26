<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineVault</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif !important; }
        body { background: #0a0f0d; color: #d1fae5; margin: 0; }
        .cv-sidebar {
            position: fixed; top: 0; left: 0;
            width: 220px; height: 100vh;
            background: #060c09; border-right: 1px solid #0d2018;
            display: flex; flex-direction: column;
            padding: 1.25rem 1rem; z-index: 100;
        }
        .cv-brand {
            display: flex; align-items: center; gap: 10px;
            text-decoration: none; margin-bottom: 2rem; padding: 0 .5rem;
        }
        .cv-brand-icon {
            width: 34px; height: 34px; background: #10b981; border-radius: 10px;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .cv-brand-name { font-size: 16px; font-weight: 800; color: #ecfdf5; letter-spacing: -.02em; }
        .cv-nav-label {
            font-size: 10px; font-weight: 700; text-transform: uppercase;
            letter-spacing: .1em; color: #1a4d35;
            padding: 0 .75rem; margin-bottom: .5rem; margin-top: 1rem;
        }
        .cv-nav-item {
            display: flex; align-items: center; gap: 10px;
            padding: .6rem .75rem; border-radius: 10px;
            font-size: 13px; font-weight: 600; color: #34785a;
            text-decoration: none; transition: background .12s, color .12s; margin-bottom: 2px;
        }
        .cv-nav-item:hover { background: #0d2018; color: #6ee7b7; }
        .cv-nav-item.active { background: #0d2018; color: #10b981; }
        .cv-nav-item i { font-size: 17px; }
        .cv-sidebar-footer { margin-top: auto; border-top: 1px solid #0d2018; padding-top: 1rem; }
        .cv-user-card {
            display: flex; align-items: center; gap: 10px;
            padding: .6rem .75rem; border-radius: 10px;
            background: #0d2018; margin-bottom: .5rem;
        }
        .cv-user-avatar {
            width: 32px; height: 32px; border-radius: 8px;
            background: #10b981; color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 800; flex-shrink: 0;
            overflow: hidden;
        }
        .cv-user-name { font-size: 13px; font-weight: 700; color: #ecfdf5; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .cv-user-role { font-size: 10px; color: #10b981; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; }
        .cv-logout-btn {
            display: flex; align-items: center; gap: 10px;
            padding: .6rem .75rem; border-radius: 10px;
            font-size: 13px; font-weight: 600; color: #f87171;
            background: none; border: none; width: 100%; cursor: pointer; transition: background .12s;
        }
        .cv-logout-btn:hover { background: #1c0a0a; }
        .cv-main { margin-left: 220px; padding: 2rem; min-height: 100vh; }
        .cv-topbar {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 2rem; padding-bottom: 1rem; border-bottom: 1px solid #0d2018;
        }
        .cv-topbar-title { font-size: 13px; color: #34785a; font-weight: 600; }
        .cv-topbar-badge {
            display: flex; align-items: center; gap: 6px;
            background: #111a15; border: 1px solid #0d2018;
            border-radius: 99px; padding: 4px 12px;
            font-size: 12px; font-weight: 600; color: #34785a;
        }
        .cv-online-dot { width: 7px; height: 7px; background: #10b981; border-radius: 50%; display: inline-block; }
        @media (max-width: 768px) {
            .cv-sidebar { transform: translateX(-100%); transition: transform .2s; }
            .cv-sidebar.open { transform: translateX(0); }
            .cv-main { margin-left: 0; padding: 1rem; }
            .cv-mobile-toggle { display: flex !important; }
        }
        .cv-mobile-toggle { display: none; }
    </style>
</head>
<body>

<aside class="cv-sidebar" id="cvSidebar">
    <a href="/dashboard" class="cv-brand">
        <div class="cv-brand-icon">
            <i class="bi bi-camera-reels-fill text-white" style="font-size:16px"></i>
        </div>
        <span class="cv-brand-name">CineVault</span>
    </a>

    <div class="cv-nav-label">Main Menu</div>
    <a href="/dashboard" class="cv-nav-item {{ request()->is('dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-1x2-fill"></i> Dashboard
    </a>
    <a href="/movies" class="cv-nav-item {{ request()->is('movies*') ? 'active' : '' }}">
        <i class="bi bi-camera-reels-fill"></i> Movies
    </a>
    <a href="/profile" class="cv-nav-item {{ request()->is('profile*') ? 'active' : '' }}">
        <i class="bi bi-person-circle"></i> My Profile
    </a>

    @auth
    @if(Auth::user()->isAdmin())
    <div class="cv-nav-label">Admin</div>
    <a href="/users" class="cv-nav-item {{ request()->is('users*') ? 'active' : '' }}">
        <i class="bi bi-people-fill"></i> Users
    </a>
    @endif
    @endauth

    <div class="cv-sidebar-footer">
        @auth
        <div class="cv-user-card">
            <div class="cv-user-avatar">
                @if(Auth::user()->avatar)
                    <img src="{{ asset('storage/' . Auth::user()->avatar) }}"
                        style="width:100%;height:100%;object-fit:cover">
                @else
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                @endif
            </div>
            <div style="overflow:hidden">
                <div class="cv-user-name">{{ Auth::user()->name }}</div>
                <div class="cv-user-role">
                    <i class="bi bi-{{ Auth::user()->isAdmin() ? 'shield-fill-check' : 'person-fill' }} me-1"></i>
                    {{ Auth::user()->role }}
                </div>
            </div>
        </div>
        <form action="/logout" method="POST">
            @csrf
            <button type="submit" class="cv-logout-btn">
                <i class="bi bi-box-arrow-left" style="font-size:17px"></i> Logout
            </button>
        </form>
        @endauth
    </div>
</aside>

<main class="cv-main">
    <div class="cv-topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn cv-mobile-toggle p-1"
                style="background:#0d2018;border:none;color:#6ee7b7;border-radius:8px"
                onclick="document.getElementById('cvSidebar').classList.toggle('open')">
                <i class="bi bi-list" style="font-size:20px"></i>
            </button>
            <span class="cv-topbar-title">
                @if(request()->is('dashboard'))
                    <i class="bi bi-grid-1x2-fill me-1" style="color:#10b981"></i> Dashboard
                @elseif(request()->is('movies*'))
                    <i class="bi bi-camera-reels-fill me-1" style="color:#10b981"></i> Movie List
                @elseif(request()->is('users*'))
                    <i class="bi bi-people-fill me-1" style="color:#10b981"></i> Users
                @elseif(request()->is('profile*'))
                    <i class="bi bi-person-circle me-1" style="color:#10b981"></i> My Profile
                @else
                    CineVault
                @endif
            </span>
        </div>
        @auth
        <div class="cv-topbar-badge">
            <span class="cv-online-dot"></span>
            {{ Auth::user()->name }}
            @if(Auth::user()->isAdmin())
                <span class="ms-1" style="color:#10b981">· Admin</span>
            @endif
        </div>
        @endauth
    </div>

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.toast').forEach(function (el) {
            new bootstrap.Toast(el, { delay: 4000 }).show();
        });
    });
</script>
</body>
</html>