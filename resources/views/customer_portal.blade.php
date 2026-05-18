<x-app-layout>
    @section('header_title', 'Customer Portal')

    <style>
        .portal-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .premium-card {
            background: #ffffff;
            border-radius: 32px;
            overflow: hidden;
            border: 1px solid rgba(123, 91, 42, 0.1);
            box-shadow: 0 20px 50px -12px rgba(74, 53, 32, 0.12);
            position: relative;
        }

        .card-banner {
            height: 160px;
            background: linear-gradient(135deg, #7B5B2A, #4A3520);
            position: relative;
            overflow: hidden;
        }

        .card-banner::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background-image: radial-gradient(circle at 2px 2px, rgba(255,255,255,0.05) 1px, transparent 0);
            background-size: 24px 24px;
        }

        .avatar-wrapper {
            width: 100px;
            height: 100px;
            background: #FAF5ED;
            border: 6px solid #ffffff;
            border-radius: 30px;
            position: absolute;
            top: 110px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: #7B5B2A;
            box-shadow: 0 10px 25px -5px rgba(74, 53, 32, 0.15);
            z-index: 2;
        }

        .card-body {
            padding: 4.5rem 2.5rem 3rem;
            text-align: center;
        }

        .welcome-text h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.25rem;
            font-weight: 900;
            color: #2D1B0E;
            margin-bottom: 0.5rem;
            letter-spacing: -0.01em;
        }

        .welcome-text p {
            color: #8B7355;
            font-size: 1rem;
            font-weight: 500;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
            margin: 2.5rem 0;
        }

        .stat-item {
            background: #FAF5ED;
            border: 1px solid rgba(123, 91, 42, 0.08);
            border-radius: 24px;
            padding: 1.75rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            text-align: left;
            position: relative;
            overflow: hidden;
        }

        .stat-item:hover {
            transform: translateY(-4px);
            background: #ffffff;
            box-shadow: 0 12px 24px -8px rgba(74, 53, 32, 0.1);
            border-color: rgba(123, 91, 42, 0.2);
        }

        .stat-label {
            font-size: 0.7rem;
            font-weight: 800;
            color: #8B7355;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 0.5rem;
            display: block;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 900;
            color: #2D1B0E;
            display: block;
        }

        .stat-icon {
            position: absolute;
            right: 1.5rem;
            bottom: 1.5rem;
            font-size: 1.75rem;
            opacity: 0.15;
            transition: opacity 0.3s;
        }

        .stat-item:hover .stat-icon {
            opacity: 0.4;
        }

        .action-group {
            display: flex;
            gap: 1rem;
            justify-content: center;
        }

        .btn-primary {
            background: #7B5B2A;
            color: #ffffff;
            padding: 1.15rem 2.5rem;
            border-radius: 18px;
            font-weight: 800;
            text-decoration: none;
            font-size: 1rem;
            transition: all 0.3s;
            box-shadow: 0 8px 20px -6px rgba(123, 91, 42, 0.4);
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-primary:hover {
            background: #4A3520;
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -6px rgba(123, 91, 42, 0.5);
        }

        .btn-secondary {
            background: transparent;
            color: #7B5B2A;
            padding: 1.15rem 2.5rem;
            border-radius: 18px;
            font-weight: 800;
            text-decoration: none;
            font-size: 1rem;
            border: 2px solid rgba(123, 91, 42, 0.2);
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-secondary:hover {
            border-color: #7B5B2A;
            background: rgba(123, 91, 42, 0.04);
            transform: translateY(-2px);
        }

        @media (max-width: 640px) {
            .stats-grid { grid-template-columns: 1fr; }
            .action-group { flex-direction: column; }
        }
    </style>

    <div class="portal-container">
        <div class="premium-card">
            <!-- Banner Decoration -->
            <div class="card-banner"></div>
            
            <div class="card-body">

                <div class="stats-grid">
                    <div class="stat-item">
                        <span class="stat-label">Loyalty Points</span>
                        <span class="stat-value">1,250</span>
                        <div class="stat-icon">✨</div>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Orders Placed</span>
                        <span class="stat-value">12</span>
                        <div class="stat-icon">🛍️</div>
                    </div>
                </div>

                <div class="action-group">
                    <a href="{{ route('customer.menu') }}" class="btn-primary">
                        <span>Order Now</span>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </a>
                    <a href="{{ route('customer.orders') }}" class="btn-secondary">
                        <span>Past Orders</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Summary Footer -->
        <div style="margin-top: 2rem; text-align: center; color: #8B7355; font-size: 0.85rem; font-weight: 500;">
            <p>Member since {{ auth()->user()->created_at->format('F Y') }}</p>
        </div>
    </div>
</x-app-layout>
