<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tuslob Buwa — Authentic Cebuano Gastronomy</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,700;0,800;0,900;1,700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        :root {
            --accent: #5C3A21;
            --accent-soft: #8D6E63;
            --accent-glass: rgba(92, 58, 33, 0.08);
            --bg-body: #FAF7F2;
            --bg-card: #FFFFFF;
            --text-main: #2D1B0E;
            --text-muted: #8B7355;
            --border: rgba(92, 58, 33, 0.1);
            --shadow-premium: 0 30px 60px -12px rgba(92, 58, 33, 0.15);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg-body);
            color: var(--text-main);
            overflow-x: hidden;
            line-height: 1.6;
            scroll-behavior: smooth;
        }

        /* Cinematic Hero Section */
        .hero-section {
            height: 100vh;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: #000;
        }

        .hero-video-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.6;
            filter: saturate(0.8) contrast(1.1);
            transform: scale(1.1);
            animation: slowPan 20s infinite alternate ease-in-out;
        }

        @keyframes slowPan {
            from { transform: scale(1.1) translateX(-2%); }
            to { transform: scale(1.1) translateX(2%); }
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to bottom, rgba(0,0,0,0.3) 0%, rgba(250, 247, 242, 1) 95%);
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 10;
            text-align: center;
            max-width: 1000px;
            padding: 2rem;
            animation: fadeInUp 1.5s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); filter: blur(10px); }
            to { opacity: 1; transform: translateY(0); filter: blur(0); }
        }

        .brand-eyebrow {
            font-size: 0.9rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.6em;
            color: #FFFFFF;
            margin-bottom: 2rem;
            opacity: 0.8;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
            display: block;
        }

        .brand-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(4rem, 15vw, 10rem);
            font-weight: 900;
            line-height: 0.85;
            color: #FFFFFF;
            margin-bottom: 3rem;
            letter-spacing: -0.04em;
            text-shadow: 0 10px 30px rgba(0,0,0,0.4);
        }

        .hero-actions {
            display: flex;
            gap: 2rem;
            justify-content: center;
            align-items: center;
            margin-top: 4rem;
        }

        .btn-elite {
            padding: 1.5rem 4rem;
            background: var(--accent);
            color: #FAF7F2;
            text-decoration: none;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.25em;
            font-size: 0.95rem;
            border-radius: 60px;
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 20px 40px rgba(92, 58, 33, 0.3);
            display: inline-flex;
            align-items: center;
            gap: 1.25rem;
            border: 2px solid transparent;
        }

        .btn-elite:hover {
            transform: translateY(-8px);
            background: #FFFFFF;
            color: var(--accent);
            box-shadow: 0 30px 60px rgba(0,0,0,0.2);
            border-color: var(--accent);
        }

        .btn-portal-top {
            padding: 0.8rem 2rem;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1.5px solid rgba(255, 255, 255, 0.3);
            color: #FFFFFF;
            text-decoration: none;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            font-size: 0.75rem;
            border-radius: 50px;
            transition: 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .btn-portal-top:hover {
            background: #FFFFFF;
            color: var(--accent);
            border-color: #FFFFFF;
            transform: scale(1.05);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }



        /* Scroll Indicator */
        .scroll-indicator {
            position: absolute;
            bottom: 4rem;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1rem;
            color: var(--text-main);
            opacity: 0.6;
        }

        .scroll-line {
            width: 1.5px; height: 60px;
            background: var(--accent);
            transform-origin: top;
            animation: growLine 2s infinite alternate ease-in-out;
        }

        @keyframes growLine {
            from { transform: scaleY(0.4); opacity: 0.2; }
            to { transform: scaleY(1); opacity: 1; }
        }

        /* Premium Footer */
        footer {
            background: #FFFFFF;
            padding: 8rem 2rem 4rem;
            border-top: 1px solid var(--border);
            text-align: center;
        }

        .footer-logo {
            font-family: 'Playfair Display', serif;
            font-size: 3rem;
            font-weight: 900;
            color: var(--accent);
            margin-bottom: 1.5rem;
        }

        .footer-meta {
            color: var(--text-muted);
            font-weight: 700;
            font-size: 0.9rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            margin-bottom: 4rem;
        }



        .copyright {
            opacity: 0.3;
            font-size: 0.75rem;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        /* MODAL STYLING */
        .modal-backdrop {
            position: fixed; inset: 0;
            background: rgba(45, 27, 14, 0.4);
            backdrop-filter: blur(15px);
            z-index: 2000;
            display: none;
            align-items: center; justify-content: center;
            animation: fadeIn 0.4s ease;
        }
        .modal-card {
            background: var(--bg-card);
            width: 100%; max-width: 480px;
            border-radius: 40px; border: 1px solid var(--border);
            padding: 4rem; position: relative;
            box-shadow: var(--shadow-premium);
            animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes slideUp { from { opacity: 0; transform: translateY(40px); } to { opacity: 1; transform: translateY(0); } }

        .modal-close {
            position: absolute; top: 2rem; right: 2rem;
            background: none; border: none; font-size: 2rem;
            color: var(--text-muted); cursor: pointer;
            transition: 0.3s;
        }
        .modal-close:hover { color: var(--accent); transform: rotate(90deg); }

        .modal-header { text-align: center; margin-bottom: 3rem; }
        .modal-header h2 { font-family: 'Playfair Display', serif; font-size: 2.5rem; margin-bottom: 0.75rem; }
        .modal-header p { font-size: 0.95rem; color: var(--text-muted); font-weight: 600; }

        .modal-group { margin-bottom: 2rem; }
        .modal-group label { display: block; margin-bottom: 0.75rem; font-size: 0.75rem; font-weight: 900; text-transform: uppercase; letter-spacing: 0.1em; color: var(--accent-soft); }
        .modal-group input {
            width: 100%; padding: 1.25rem 1.5rem;
            background: var(--bg-body); border: 1.5px solid var(--border);
            border-radius: 20px; color: var(--text-main); font-family: inherit;
            font-weight: 700; transition: 0.3s;
        }
        .modal-group input:focus { outline: none; border-color: var(--accent); background: #FFF; box-shadow: 0 0 0 5px var(--accent-glass); }

        @media (max-width: 1000px) {
            .features-grid { grid-template-columns: 1fr; }
            .hero-actions { flex-direction: column; gap: 2rem; }
            .section-title { font-size: 2.5rem; }
            .footer-nav { flex-wrap: wrap; gap: 2rem; }
        }
    </style>
</head>
<body>
    <nav style="position: absolute; top: 3rem; right: 4rem; z-index: 100;">
        <button onclick="openLoginModal()" class="btn-portal-top">Portal Log in</button>
    </nav>

    <!-- LOGIN MODAL -->
    <div id="loginModal" class="modal-backdrop">
        <div class="modal-card">
            <button class="modal-close" onclick="closeLoginModal()">&times;</button>
            <div class="modal-header">
                <h2>Welcome Back</h2>
                <p>Please enter your credentials to access the management portal.</p>
            </div>
            
            <form method="POST" action="/login">
                @csrf
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <div class="modal-group">
                    <label>Username</label>
                    <input type="text" name="username" required placeholder="Enter username">
                </div>
                <div class="modal-group">
                    <label>Password</label>
                    <input type="password" name="password" required placeholder="••••••••">
                </div>
                <div style="text-align: center;">
                    <button type="submit" class="btn-elite" style="width: auto; padding: 1rem 3rem;">Log in</button>
                </div>
            </form>
        </div>
    </div>

    <section class="hero-section">
        <img src="/tuslob_buwa_hero_v2_1777560581044.png" class="hero-video-bg" alt="Gourmet Experience">
        <div class="hero-overlay"></div>
        
        <div class="hero-content">
            <h1 class="brand-title">Tuslob<br>Buwa</h1>
            
            <div class="hero-actions">
                <a href="{{ route('public.menu') }}" class="btn-elite">
                    Explore The Menu
                    <i data-lucide="chevron-right" style="width: 24px; height: 24px;"></i>
                </a>
            </div>
        </div>

        <div class="scroll-indicator">
            <span style="font-size: 0.7rem; font-weight: 900; text-transform: uppercase; letter-spacing: 0.3em;">Discover</span>
            <div class="scroll-line"></div>
        </div>
    </section>



    <footer>
        <div class="footer-logo">Tuslob Buwa</div>
        <p class="footer-meta">Original Puso &middot; Authentic Tuslob Buwa &middot; Matina Pangi Davao City</p>
        


        <div class="copyright">
            &copy; {{ date('Y') }} Tuslob Buwa Gastronomy &middot; Handcrafted Excellence
        </div>
    </footer>

    <script>
        lucide.createIcons();

        function openLoginModal() {
            document.getElementById('loginModal').style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeLoginModal() {
            document.getElementById('loginModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Close modal on outside click
        window.onclick = function(event) {
            let modal = document.getElementById('loginModal');
            if (event.target == modal) {
                closeLoginModal();
            }
        }
    </script>
</body>
</html>
