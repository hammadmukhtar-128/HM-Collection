<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'HM Collection')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f8f9fa; min-height: 100vh; }

        /* ── Navbar ── */
        .navbar {
            background: rgba(255,255,255,0.97);
            backdrop-filter: blur(12px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.08);
            padding: 0.85rem 2rem;
            position: sticky; top: 0; z-index: 1000;
        }
        .navbar-inner {
            display: flex; justify-content: space-between; align-items: center;
            max-width: 1280px; margin: 0 auto;
        }
        .navbar-brand {
            font-size: 1.6rem; font-weight: 800;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            text-decoration: none; letter-spacing: -0.5px;
        }
        .nav-links { display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap; }

        /* ── Buttons ── */
        .btn {
            padding: 0.45rem 1.1rem; border-radius: 8px; border: none;
            font-weight: 500; cursor: pointer; transition: all 0.25s;
            text-decoration: none; display: inline-flex; align-items: center;
            gap: 0.35rem; font-size: 0.875rem; white-space: nowrap;
        }
        .btn-ghost { background: transparent; border: 1.5px solid #e2e8f0; color: #475569; }
        .btn-ghost:hover { border-color: #667eea; color: #667eea; background: #f0f0ff; }

        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white; border: none;
        }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(102,126,234,0.4); }

        .btn-admin {
            background: linear-gradient(135deg, #1e1b4b, #312e81);
            color: white; border: none; font-size: 0.8rem; padding: 0.4rem 1rem;
        }
        .btn-admin:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(30,27,75,0.4); }

        .btn-danger { background: #fee2e2; color: #dc2626; border: 1.5px solid #fecaca; }
        .btn-danger:hover { background: #dc2626; color: white; }

        .cart-btn { position: relative; }
        .cart-badge {
            position: absolute; top: -7px; right: -7px;
            background: #ef4444; color: white; border-radius: 50%;
            width: 18px; height: 18px; display: flex; align-items: center;
            justify-content: center; font-size: 0.65rem; font-weight: 700;
        }

        /* ── Cards / layout ── */
        .card {
            background: white; border-radius: 16px; padding: 2rem;
            box-shadow: 0 4px 24px rgba(0,0,0,0.06);
        }
        .form-group { margin-bottom: 1.5rem; }
        .form-label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: #374151; font-size: 0.9rem; }
        .form-control {
            width: 100%; padding: 0.75rem 1rem; border: 2px solid #e5e7eb;
            border-radius: 10px; font-size: 0.95rem; transition: border-color 0.25s;
            font-family: 'Inter', sans-serif; color: #111;
        }
        .form-control:focus { outline: none; border-color: #667eea; box-shadow: 0 0 0 3px rgba(102,126,234,0.12); }
        .error { color: #ef4444; font-size: 0.82rem; margin-top: 0.3rem; }

        .alert { padding: 1rem 1.25rem; border-radius: 10px; margin-bottom: 1.25rem; font-size: 0.9rem; }
        .alert-danger  { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .alert-success { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
        .alert-info    { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }

        main { max-width: 1280px; margin: 0 auto; padding: 2rem; }

        /* ── Watch card ── */
        .watch-card {
            background: white; border-radius: 16px; overflow: hidden;
            box-shadow: 0 2px 16px rgba(0,0,0,0.07); transition: all 0.3s;
            display: flex; flex-direction: column;
        }
        .watch-card:hover { transform: translateY(-6px); box-shadow: 0 12px 36px rgba(0,0,0,0.13); }
        .watch-card img { width: 100%; height: 220px; object-fit: cover; }
        .watch-card-body { padding: 1.25rem; flex: 1; display: flex; flex-direction: column; }
        .watch-brand { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #667eea; }
        .watch-name  { font-size: 1.05rem; font-weight: 700; color: #1e293b; margin: 0.25rem 0 0.5rem; }
        .watch-price { font-size: 1.2rem; font-weight: 800; color: #667eea; margin-bottom: 1rem; }
        .watch-actions { display: flex; gap: 0.5rem; margin-top: auto; }

        /* ── Badge ── */
        .badge { padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.78rem; font-weight: 600; }
        .badge-pending   { background: #fef3c7; color: #d97706; }
        .badge-completed { background: #d1fae5; color: #065f46; }
        .badge-cancelled { background: #fee2e2; color: #dc2626; }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .navbar { padding: 0.75rem 1rem; }
            .nav-links { gap: 0.35rem; }
            .btn { padding: 0.4rem 0.8rem; font-size: 0.8rem; }
            main { padding: 1rem; }
        }
    </style>
    @yield('styles')
</head>
<body>
    <nav class="navbar">
        <div class="navbar-inner">
            <a href="{{ route('home') }}" class="navbar-brand">⌚ HM Collection</a>
            <div class="nav-links">
                <a href="{{ route('home') }}" class="btn btn-ghost">Home</a>
                <a href="{{ route('about') }}" class="btn btn-ghost">About</a>
                <a href="{{ route('contact') }}" class="btn btn-ghost">Contact</a>

                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-ghost">Dashboard</a>
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-admin">🛡 Admin Panel</a>
                    @endif
                    <a href="{{ route('orders.index') }}" class="btn btn-ghost">My Orders</a>
                    <a href="{{ route('cart.index') }}" class="btn btn-ghost cart-btn">
                        🛒 Cart
                        @if(isset($globalCartItemCount) && $globalCartItemCount > 0)
                            <span class="cart-badge">{{ $globalCartItemCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('profile.show') }}" class="btn btn-ghost">Profile</a>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-danger">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                    <a href="{{ route('admin.login') }}" class="btn btn-admin">🛡 Admin Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <main>
        @if(session('success'))
            <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">⚠️ {{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul style="list-style:none;padding:0;">
                    @foreach($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>

    @yield('scripts')
    @stack('scripts')
</body>
</html>
