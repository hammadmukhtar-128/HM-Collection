<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login – HM Collection</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family:'Inter',sans-serif;
            min-height:100vh;
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            display:flex; flex-direction:column; align-items:center; justify-content:center;
        }
        .brand {
            font-size:1.8rem; font-weight:800; color:white;
            margin-bottom:2rem; letter-spacing:-0.5px; opacity:0.95;
        }
        .brand span { color:#a78bfa; }
        .panel {
            background:rgba(255,255,255,0.04);
            border:1px solid rgba(255,255,255,0.1);
            backdrop-filter:blur(20px);
            border-radius:20px; padding:2.5rem; width:100%; max-width:420px;
            box-shadow:0 32px 80px rgba(0,0,0,0.5);
        }
        .shield-icon {
            width:64px; height:64px; background:linear-gradient(135deg,#7c3aed,#4f46e5);
            border-radius:16px; display:flex; align-items:center; justify-content:center;
            margin:0 auto 1.5rem; font-size:2rem;
        }
        h1 { color:white; font-size:1.5rem; font-weight:700; text-align:center; margin-bottom:0.4rem; }
        .subtitle { color:rgba(255,255,255,0.5); font-size:0.875rem; text-align:center; margin-bottom:2rem; }

        .form-group { margin-bottom:1.25rem; }
        .form-label { display:block; color:rgba(255,255,255,0.7); font-size:0.85rem; font-weight:500; margin-bottom:0.5rem; }
        .form-control {
            width:100%; padding:0.8rem 1rem;
            background:rgba(255,255,255,0.07); border:1.5px solid rgba(255,255,255,0.12);
            border-radius:10px; color:white; font-size:0.95rem; font-family:'Inter',sans-serif;
            transition:all 0.25s;
        }
        .form-control::placeholder { color:rgba(255,255,255,0.3); }
        .form-control:focus { outline:none; border-color:#7c3aed; background:rgba(255,255,255,0.1); box-shadow:0 0 0 3px rgba(124,58,237,0.2); }

        .error-msg { color:#f87171; font-size:0.8rem; margin-top:0.35rem; }
        .alert {
            padding:0.85rem 1rem; border-radius:10px; margin-bottom:1.5rem;
            font-size:0.875rem; background:rgba(239,68,68,0.15);
            border:1px solid rgba(239,68,68,0.3); color:#fca5a5;
        }

        .btn-submit {
            width:100%; padding:0.9rem; border:none; border-radius:10px; cursor:pointer;
            font-weight:700; font-size:1rem; font-family:'Inter',sans-serif;
            background:linear-gradient(135deg,#7c3aed,#4f46e5);
            color:white; transition:all 0.25s; margin-top:0.5rem;
        }
        .btn-submit:hover { transform:translateY(-2px); box-shadow:0 10px 30px rgba(124,58,237,0.4); }

        .back-link { display:block; text-align:center; margin-top:1.5rem; color:rgba(255,255,255,0.4); font-size:0.85rem; text-decoration:none; }
        .back-link:hover { color:rgba(255,255,255,0.8); }

        .divider { border:none; border-top:1px solid rgba(255,255,255,0.08); margin:1.5rem 0; }
        .remember-row { display:flex; align-items:center; gap:0.5rem; color:rgba(255,255,255,0.5); font-size:0.85rem; }
        .remember-row input[type="checkbox"] { accent-color:#7c3aed; }
    </style>
</head>
<body>
    <div class="brand">⌚ HM <span>Collection</span></div>

    <div class="panel">
        <div class="shield-icon">🛡</div>
        <h1>Admin Access</h1>
        <p class="subtitle">Restricted area — admins only</p>

        @if($errors->any())
            <div class="alert">
                @foreach($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Admin Email</label>
                <input type="email" name="email" class="form-control" placeholder="admin@example.com" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <div class="remember-row" style="margin-bottom:1.25rem;">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember">Keep me signed in</label>
            </div>
            <hr class="divider">
            <button type="submit" class="btn-submit">Sign In to Admin Panel →</button>
        </form>

        <a href="{{ route('home') }}" class="back-link">← Back to store</a>
    </div>
</body>
</html>
