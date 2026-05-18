<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tuslob Buwa POS — Register</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@700;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --brown-dark: #4A3520;
            --brown-main: #7B5B2A;
            --cream: #FFF8EE;
            --text-dark: #2D1B0E;
            --text-muted: #8B7355;
            --white: #ffffff;
            --border-color: rgba(123, 91, 42, 0.15);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--cream);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: absolute;
            width: 140%; height: 140%;
            top: -20%; left: -20%;
            background: radial-gradient(circle at 15% 25%, rgba(200, 155, 78, 0.1) 0%, transparent 45%);
            z-index: -1;
        }

        .reg-card {
            background: var(--white);
            width: 100%;
            max-width: 500px;
            padding: 3.5rem;
            border-radius: 32px;
            box-shadow: 0 40px 80px -15px rgba(74, 53, 32, 0.12);
            border: 1px solid rgba(123, 91, 42, 0.08);
            z-index: 10;
        }

        h2 {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            letter-spacing: -0.03em;
        }

        p {
            color: var(--text-muted);
            margin-bottom: 2.5rem;
            font-size: 0.95rem;
        }

        .input-group {
            margin-bottom: 1.25rem;
        }

        .input-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--text-muted);
        }

        .input-group input {
            width: 100%;
            padding: 0.9rem 1.25rem;
            background: rgba(123, 91, 42, 0.05);
            border: 1.5px solid var(--border-color);
            border-radius: 14px;
            font-size: 0.95rem;
            transition: all 0.3s;
        }

        .input-group input:focus {
            outline: none;
            border-color: var(--brown-main);
            box-shadow: 0 0 0 4px rgba(123, 91, 42, 0.08);
        }

        .submit-btn {
            width: 100%;
            padding: 1rem;
            background: var(--brown-main);
            color: white;
            border: none;
            border-radius: 14px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            margin: 1.5rem 0;
            transition: all 0.3s;
            box-shadow: 0 8px 20px -5px rgba(123, 91, 42, 0.3);
        }

        .submit-btn:hover {
            background: var(--brown-dark);
            transform: translateY(-2px);
        }

        .footer-link {
            text-align: center;
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .footer-link a {
            color: var(--brown-main);
            font-weight: 700;
            text-decoration: none;
        }

        .bg-deco {
            position: fixed;
            font-size: 3rem;
            opacity: 0.05;
            z-index: 0;
        }
    </style>
</head>
<body>
    <div class="bg-deco" style="top: 10%; left: 10%;">🥘</div>
    <div class="bg-deco" style="bottom: 15%; right: 10%;">🍚</div>

    <div class="reg-card">
        <h2>Join us today</h2>
        <p>Create an account to start ordering your favorites.</p>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="input-group">
                <label>Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="e.g. John Doe">
                @error('name') <span style="color:red; font-size:0.7rem;">{{ $message }}</span> @enderror
            </div>

            <div class="input-group">
                <label>Contact Number</label>
                <input type="text" name="contact_number" value="{{ old('contact_number') }}" required placeholder="e.g. 09123456789">
                @error('contact_number') <span style="color:red; font-size:0.7rem;">{{ $message }}</span> @enderror
            </div>

            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" value="{{ old('username') }}" required placeholder="Choose a unique username">
                @error('username') <span style="color:red; font-size:0.7rem;">{{ $message }}</span> @enderror
            </div>

            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="your@email.com">
                @error('email') <span style="color:red; font-size:0.7rem;">{{ $message }}</span> @enderror
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="••••••••">
                @error('password') <span style="color:red; font-size:0.7rem;">{{ $message }}</span> @enderror
            </div>

            <div class="input-group">
                <label>Confirm Password</label>
                <input type="password" name="password_confirmation" required placeholder="••••••••">
            </div>

            <button type="submit" class="submit-btn">Create Account</button>

            <div class="footer-link">
                Already have an account? <a href="{{ route('login') }}">Sign In</a>
            </div>
        </form>
    </div>
</body>
</html>
