<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tuslob Buwa — Staff Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-body: #FAF7F2;
            --bg-card: #FFFFFF;
            --accent: #5C3A21;
            --accent-soft: #8D6732;
            --text-primary: #2D1B0E;
            --text-secondary: #8D6732;
            --border: #E8E2D9;
            --accent-glow: rgba(92, 58, 33, 0.15);
            --shadow-premium: 0 30px 60px -12px rgba(92, 58, 33, 0.12), 0 18px 36px -18px rgba(0, 0, 0, 0.1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg-body);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-primary);
            overflow: hidden;
            position: relative;
        }

        /* Cafe Texture Background */
        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image: radial-gradient(var(--accent-soft) 0.5px, transparent 0.5px);
            background-size: 30px 30px;
            opacity: 0.05;
            z-index: 0;
        }

        .login-container {
            width: 100%; max-width: 480px; padding: 2rem;
            z-index: 10; position: relative;
            animation: fadeIn 1s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .brand { text-align: center; margin-bottom: 3rem; }
        .brand-name {
            font-family: 'Playfair Display', serif;
            font-size: 4.5rem; font-weight: 900; line-height: 0.8;
            color: var(--accent);
            margin-bottom: 0.75rem;
            letter-spacing: -0.04em;
        }
        .brand-sub {
            font-size: 0.8rem; color: var(--text-secondary);
            text-transform: uppercase; letter-spacing: 0.4em; font-weight: 800;
        }

        .login-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 40px;
            padding: 4rem 3.5rem;
            box-shadow: var(--shadow-premium);
            position: relative;
        }

        .card-header { margin-bottom: 2.5rem; text-align: center; }
        .card-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem; font-weight: 900;
            margin-bottom: 0.75rem; color: var(--text-primary);
        }
        .card-header p { font-size: 0.95rem; color: var(--text-secondary); font-weight: 500; }

        .form-group { margin-bottom: 1.5rem; }
        .form-group label {
            display: block; margin-bottom: 0.75rem;
            font-size: 0.75rem; font-weight: 800;
            color: var(--text-secondary); text-transform: uppercase; letter-spacing: 0.15em;
        }
        .form-group input {
            width: 100%; padding: 1.2rem 1.5rem;
            background: var(--bg-body);
            border: 1.5px solid var(--border);
            border-radius: 20px;
            color: var(--text-primary);
            font-size: 1rem; font-family: inherit; font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .form-group input:focus {
            outline: none; border-color: var(--accent);
            box-shadow: 0 0 0 4px var(--accent-glow);
        }

        .btn-login {
            width: 100%; padding: 1.25rem;
            background: var(--accent);
            color: #FAF7F2;
            border: none; border-radius: 20px;
            font-size: 0.95rem; font-weight: 800; text-transform: uppercase;
            letter-spacing: 0.15em; cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin-top: 1.5rem;
            box-shadow: 0 10px 25px var(--accent-glow);
        }
        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px var(--accent-glow);
            filter: brightness(1.1);
        }

        .error-box {
            background: #FEF2F2;
            border: 1px solid #FEE2E2;
            color: #B91C1C; padding: 1.25rem; border-radius: 18px;
            font-size: 0.9rem; font-weight: 700; margin-bottom: 2rem;
            text-align: center;
        }

        .login-hint {
            margin-top: 3rem; padding-top: 2rem;
            border-top: 1px solid var(--border);
            font-size: 0.75rem; color: var(--text-secondary);
            text-align: center;
        }
        .hint-title { font-weight: 800; color: var(--accent-soft); margin-bottom: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; }
        .hint-grid { display: flex; justify-content: center; gap: 1.5rem; font-weight: 700; }

        .footer-text {
            text-align: center; margin-top: 3rem;
            font-size: 0.75rem; color: var(--text-secondary);
            text-transform: uppercase; letter-spacing: 0.2em; font-weight: 700;
            opacity: 0.6;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="brand">
            <div class="brand-name">Tuslob Buwa</div>
            <div class="brand-sub">Log in</div>
        </div>

        <div class="login-card">
            <div class="card-header">
                <h1>Welcome Back</h1>
            </div>

            @if ($errors->any())
                <div class="error-box">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="/login">
                @csrf
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" required placeholder="Username">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required placeholder="••••••••">
                </div>
                <button type="submit" class="btn-login">Log in</button>
            </form>
        </div>

        <div class="footer-text">
            &copy; {{ date('Y') }} &middot; Premium Cafe OS
        </div>
    </div>
</body>
</html>