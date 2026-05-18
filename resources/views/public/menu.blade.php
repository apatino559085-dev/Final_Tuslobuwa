<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tuslob Buwa — Our Menu</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,700;0,800;0,900;1,700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --accent: #5C3A21;
            --accent-soft: #8D6E63;
            --accent-glass: rgba(92, 58, 33, 0.08);
            --bg-body: #FAF7F2;
            --bg-card: #FFFFFF;
            --text-main: #2D1B0E;
            --text-muted: #8B7355;
            --border: rgba(92, 58, 33, 0.12);
            --shadow-premium: 0 20px 40px -15px rgba(92, 58, 33, 0.15);
            --radius-lg: 32px;
            --radius-md: 20px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; -webkit-tap-highlight-color: transparent; }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            line-height: 1.6;
            padding-bottom: 140px;
            overflow-x: hidden;
        }

        /* Ambient background texture */
        body::after {
            content: ""; position: fixed; inset: 0; opacity: 0.03; z-index: -1; pointer-events: none;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.65'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
        }

        header {
            padding: 5rem 2rem 3rem;
            text-align: center;
            position: relative;
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(3.5rem, 12vw, 6rem);
            font-weight: 900;
            color: var(--accent);
            letter-spacing: -0.04em;
            margin-bottom: 0.5rem;
            line-height: 1;
        }

        .hero-subtitle {
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.3em;
            color: var(--text-muted);
            margin-top: 1rem;
        }

        /* Premium Nav Tabs */
        .nav-scroller {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(250, 247, 242, 0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 0.75rem 0;
        }

        .nav-tabs {
            display: flex;
            justify-content: center;
            gap: 0.75rem;
            max-width: 1200px;
            margin: 0 auto;
            overflow-x: auto;
            scrollbar-width: none;
            padding: 0 1.5rem;
        }
        .nav-tabs::-webkit-scrollbar { display: none; }

        .tab-btn {
            padding: 0.8rem 1.6rem;
            background: transparent;
            border: 1px solid transparent;
            border-radius: 50px;
            color: var(--text-muted);
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            white-space: nowrap;
        }

        .tab-btn:hover { color: var(--accent); background: var(--accent-glass); }
        .tab-btn.active {
            background: var(--accent);
            color: white;
            box-shadow: 0 10px 25px var(--accent-glass);
        }

        /* Menu Grid */
        .container { max-width: 1300px; margin: 0 auto; padding: 2rem; }

        .category-section { margin-bottom: 5rem; }
        .category-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.25rem;
            font-weight: 900;
            margin-bottom: 2.5rem;
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
        .category-title::after { content: ""; flex: 1; height: 1px; background: var(--border); }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 2.5rem;
        }

        .product-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            overflow: hidden;
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-12px);
            border-color: var(--accent);
            box-shadow: var(--shadow-premium);
        }

        .product-image {
            width: 100%;
            height: 260px;
            position: relative;
            overflow: hidden;
            background: #F3F0EC;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 1s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .product-card:hover .product-image img { transform: scale(1.1); }

        .product-badge {
            position: absolute; top: 1.5rem; left: 1.5rem;
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(10px);
            padding: 6px 14px;
            border-radius: 12px;
            font-size: 0.65rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--accent);
            z-index: 2;
        }

        .product-info { padding: 2rem; flex: 1; display: flex; flex-direction: column; }
        .product-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            font-weight: 800;
            margin-bottom: 0.75rem;
            color: var(--text-main);
        }

        .product-desc {
            font-size: 0.95rem;
            color: var(--text-muted);
            margin-bottom: 2rem;
            line-height: 1.6;
            flex: 1;
        }

        .product-action {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
        }

        .product-price {
            font-size: 1.5rem;
            font-weight: 900;
            color: var(--accent);
            letter-spacing: -0.02em;
        }

        .add-to-cart {
            width: 52px; height: 52px;
            border-radius: 18px;
            background: var(--accent);
            color: white;
            border: none;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            transition: 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 8px 20px var(--accent-glass);
        }

        .add-to-cart:hover {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 12px 25px var(--accent-glass);
            background: var(--text-main);
        }

        /* Sold Out Styling */
        .product-card.is-sold-out { opacity: 0.7; filter: grayscale(1); }
        .product-card.is-sold-out .add-to-cart { background: #CBD5E1; color: white; cursor: not-allowed; box-shadow: none; pointer-events: none; }
        .product-card.is-sold-out:hover { transform: none; box-shadow: var(--shadow-premium); }
        
        .sold-out-overlay {
            position: absolute; inset: 0; background: rgba(0,0,0,0.2);
            display: flex; align-items: center; justify-content: center; z-index: 10;
        }
        .sold-out-tag {
            background: #EF4444; color: white; padding: 0.5rem 1.25rem; border: 2px solid white;
            font-weight: 900; font-size: 1.1rem; border-radius: 12px; transform: rotate(-15deg);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        /* Cart Floating Bar */
        .cart-float {
            position: fixed;
            bottom: 2.5rem;
            left: 50%;
            transform: translateX(-50%) translateY(150%);
            width: calc(100% - 3rem);
            max-width: 500px;
            background: var(--text-main);
            color: white;
            padding: 1rem 1rem 1rem 2rem;
            border-radius: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            box-shadow: 0 30px 60px -10px rgba(0,0,0,0.4);
            transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .cart-float.active { transform: translateX(-50%) translateY(0); }

        .cart-summary { display: flex; flex-direction: column; }
        .cart-total { font-size: 1.5rem; font-weight: 900; letter-spacing: -0.02em; }
        .cart-items { font-size: 0.7rem; font-weight: 800; text-transform: uppercase; opacity: 0.6; letter-spacing: 0.05em; }

        .btn-checkout {
            background: var(--accent);
            color: white;
            padding: 1.25rem 2rem;
            border-radius: 18px;
            font-weight: 900;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-checkout:hover { filter: brightness(1.2); transform: translateX(5px); }

        /* Modal Premium */
        .modal-overlay {
            position: fixed; inset: 0;
            background: rgba(45, 27, 14, 0.5);
            backdrop-filter: blur(10px);
            z-index: 2000;
            display: none;
            align-items: center; justify-content: center;
            padding: 1.5rem;
        }
        .modal-overlay.active { display: flex; }

        .modal-card {
            background: var(--bg-card);
            width: 100%;
            max-width: 480px;
            border-radius: var(--radius-lg);
            padding: 3rem;
            position: relative;
            animation: modalPop 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 50px 100px -20px rgba(0,0,0,0.3);
        }

        @keyframes modalPop { from { transform: scale(0.9) translateY(20px); opacity: 0; } to { transform: scale(1) translateY(0); opacity: 1; } }

        .modal-header { text-align: center; margin-bottom: 2.5rem; }
        .modal-header h2 { font-family: 'Playfair Display', serif; font-size: 2.5rem; font-weight: 900; color: var(--accent); }
        
        .form-label { display: block; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.75rem; letter-spacing: 0.1em; }
        .form-control {
            width: 100%; padding: 1.25rem; border: 1.5px solid var(--border); border-radius: 16px;
            font-family: inherit; font-size: 1.1rem; font-weight: 700; color: var(--text-main);
            margin-bottom: 2rem; outline: none; transition: 0.3s; background: #FDFBFA;
        }
        .form-control:focus { border-color: var(--accent); box-shadow: 0 0 0 4px var(--accent-glass); background: white; }

        .order-row { display: flex; justify-content: space-between; padding: 1rem 0; border-bottom: 1px solid var(--border); font-weight: 700; font-size: 0.95rem; }
        .order-row:last-child { border-bottom: none; }

        .btn-submit-order {
            width: 100%; padding: 1.5rem; border-radius: 20px; background: var(--accent); color: white;
            font-weight: 900; font-size: 1.1rem; text-transform: uppercase; letter-spacing: 0.1em;
            border: none; cursor: pointer; transition: 0.3s; margin-top: 1rem;
            box-shadow: 0 15px 35px var(--accent-glass);
        }
        .btn-submit-order:hover { transform: translateY(-3px); box-shadow: 0 20px 40px var(--accent-glass); filter: brightness(1.1); }

        @media (max-width: 600px) {
            header { padding: 4rem 1.5rem 2rem; }
            .hero-title { font-size: 4rem; }
            .container { padding: 1.5rem; }
            .menu-grid { grid-template-columns: 1fr; }
            .modal-card { padding: 2rem; }
        }
    </style>
</head>
<body>
    <header>
        <h1 class="hero-title">The Menu</h1>
        <div class="hero-subtitle">Authentic Cebuano Gastronomy</div>
    </header>

    @if(session('success'))
        <!-- Digital Receipt Modal -->
        <div class="modal-overlay active" id="successModal">
            <div class="modal-card" style="padding: 0; overflow: hidden; border-radius: 35px; width: 95%; max-width: 450px;">
                <div style="background: var(--accent); color: white; padding: 2.5rem 2rem; text-align: center;">
                    <div style="width: 60px; height: 60px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; font-size: 2rem;">🎉</div>
                    <h2 style="font-family: 'Playfair Display', serif; font-size: 2rem; margin-bottom: 0.5rem;">Order Confirmed!</h2>
                    <p style="opacity: 0.8; font-weight: 600; font-size: 0.9rem;">Order #{{ session('order_id') }}</p>
                </div>
                
                <div style="padding: 2.5rem; background: white;">
                    <div style="text-align: center; margin-bottom: 2rem;">
                        <p style="font-weight: 800; color: var(--text-main); font-size: 1.1rem;">Thank you for your order! 🙏</p>
                        <p style="color: var(--text-muted); font-size: 0.85rem; margin-top: 5px;">Please proceed to the counter for payment.</p>
                    </div>

                    <div style="border-top: 2px dashed var(--border); padding: 1.5rem 0;">
                        @if(session('order_items'))
                            @foreach(session('order_items') as $item)
                                <div style="display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 0.95rem; font-weight: 600;">
                                    <span style="color: var(--text-muted);">{{ $item['qty'] }}x {{ $item['name'] }}</span>
                                    <span style="color: var(--text-main);">₱{{ number_format($item['subtotal'], 2) }}</span>
                                </div>
                            @endforeach
                        @endif
                    </div>

                    <div style="border-top: 2px dashed var(--border); padding: 1.5rem 0;">
                        <div style="display: flex; justify-content: space-between; font-weight: 900; font-size: 1.4rem; color: var(--accent);">
                            <span>Total Due</span>
                            <span>₱{{ number_format(session('order_total'), 2) }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-top: 10px; font-size: 0.85rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">
                            <span>Payment Method</span>
                            <span>{{ strtoupper(session('payment_method')) }}</span>
                        </div>
                    </div>

                    <button class="btn-submit-order" style="width: 100%; margin-top: 1rem;" onclick="document.getElementById('successModal').classList.remove('active')">
                        Back to Menu
                    </button>
                </div>
            </div>
        </div>
    @endif

    @if($menuItems->isEmpty())
        <div style="text-align: center; padding: 10rem 2rem; opacity: 0.3;">
            <i data-lucide="chef-hat" style="width: 64px; height: 64px; margin-bottom: 1.5rem;"></i>
            <h3 style="font-family: 'Playfair Display', serif; font-size: 2rem;">Kitchen is preparing...</h3>
            <p style="font-weight: 600;">We're refining our selection. Please check back shortly.</p>
        </div>
    @else
        <div class="nav-scroller">
            <nav class="nav-tabs">
                <button class="tab-btn active" onclick="filterMenu('all', this)">All Menu</button>
                @foreach($menuItems->keys() as $type)
                    <button class="tab-btn" onclick="filterMenu('{{ $type }}', this)">{{ $dishTypes[$type] ?? ucfirst($type) }}</button>
                @endforeach
            </nav>
        </div>

        <div class="container">
            @foreach($menuItems as $type => $dishes)
                <div class="category-section" data-category="{{ $type }}">
                    <h2 class="category-title">{{ $dishTypes[$type] ?? ucfirst($type) }}</h2>
                    <div class="menu-grid">
                        @foreach($dishes as $dish)
                            <div class="product-card {{ !$dish->is_available ? 'is-sold-out' : '' }}">
                                <div class="product-badge">{{ $dishTypes[$dish->type] ?? $dish->type }}</div>
                                <div class="product-image">
                                    @if(!$dish->is_available)
                                        <div class="sold-out-overlay">
                                            <div class="sold-out-tag">SOLD OUT</div>
                                        </div>
                                    @endif

                                    @if($dish->image)
                                        <img src="{{ $dish->image_url }}" alt="{{ $dish->name }}">
                                    @else
                                        <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; background: #FAF7F2; color: #5C3A21; opacity: 0.2; font-family:'Playfair Display', serif; font-size: 3rem; font-weight:900;">TB</div>
                                    @endif
                                </div>
                                <div class="product-info">
                                    <h3 class="product-name">{{ $dish->name }}</h3>
                                    <p class="product-desc">{{ $dish->description }}</p>
                                    <div class="product-action">
                                        <span class="product-price">₱{{ number_format($dish->price, 2) }}</span>
                                        <button class="add-to-cart" {{ !$dish->is_available ? 'disabled' : '' }} onclick="addToCart({{ $dish->product_id }}, '{{ addslashes($dish->name) }}', {{ $dish->price }})">
                                            @if($dish->is_available)
                                                <i data-lucide="plus"></i>
                                            @else
                                                <i data-lucide="slash"></i>
                                            @endif
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <div class="cart-float" id="cartBar">
        <div class="cart-summary">
            <span class="cart-total" id="cartTotal">₱0.00</span>
            <span class="cart-items" id="cartCount">0 items selected</span>
        </div>
        <button class="btn-checkout" onclick="openCheckout()">Review Order</button>
    </div>

    <div class="modal-overlay" id="checkoutModal">
        <div class="modal-card">
            <div class="modal-header">
                <h2>Finalize Order</h2>
                <p style="font-weight: 700; color: var(--text-muted); font-size: 0.9rem;">Review your items and complete checkout.</p>
            </div>
            
            <form action="{{ route('public.order.store') }}" method="POST">
                @csrf
                <input type="hidden" name="cart_data" id="cartData">
                


                <div class="form-group">
                    <label class="form-label">Payment Method</label>
                    <div style="display: flex; gap: 0.75rem; margin-bottom: 2rem;">
                        <label style="flex: 1; border: 2px solid var(--border); padding: 1.25rem 0.5rem; border-radius: 20px; cursor: pointer; text-align: center; transition: 0.3s; position: relative;">
                            <input type="radio" name="payment_method" value="cash" checked style="display: none;">
                            <div style="height: 1.5rem; margin-bottom: 5px; display: flex; align-items: center; justify-content: center;">
                                <img src="https://www.bing.com/th/id/OIP.CbsewaWg1HV32BFwpWO8cgHaF7?w=193&h=154&c=8&rs=1&qlt=90&o=6&dpr=1.2&pid=3.1&rm=2" style="height: 100%; object-fit: contain;">
                            </div>
                            <div style="font-size: 0.65rem; font-weight: 900; text-transform: uppercase; letter-spacing: 0.05em;">Cash</div>
                        </label>
                        <label style="flex: 1; border: 2px solid var(--border); padding: 1.25rem 0.5rem; border-radius: 20px; cursor: pointer; text-align: center; transition: 0.3s; position: relative;">
                            <input type="radio" name="payment_method" value="gcash" style="display: none;">
                            <div style="height: 1.5rem; margin-bottom: 5px; display: flex; align-items: center; justify-content: center;">
                                <img src="https://tse1.mm.bing.net/th/id/OIP.MJWGcNqXwA4r4nOkF0cuFAHaGL?rs=1&pid=ImgDetMain&o=7&rm=3" style="height: 100%; object-fit: contain;">
                            </div>
                            <div style="font-size: 0.65rem; font-weight: 900; text-transform: uppercase; letter-spacing: 0.05em;">GCash</div>
                        </label>
                        <label style="flex: 1; border: 2px solid var(--border); padding: 1.25rem 0.5rem; border-radius: 20px; cursor: pointer; text-align: center; transition: 0.3s; position: relative;">
                            <input type="radio" name="payment_method" value="maya" style="display: none;">
                            <div style="height: 1.5rem; margin-bottom: 5px; display: flex; align-items: center; justify-content: center;">
                                <img src="https://cdn.manilastandard.net/wp-content/uploads/2025/02/maya-logo-black.png" style="height: 100%; object-fit: contain;">
                            </div>
                            <div style="font-size: 0.65rem; font-weight: 900; text-transform: uppercase; letter-spacing: 0.05em;">Maya</div>
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Special Requests (Optional)</label>
                    <input type="text" name="notes" class="form-control" placeholder="e.g. No spicy, extra rice">
                </div>

                <div id="orderSummary" style="margin-bottom: 2rem; max-height: 200px; overflow-y: auto; padding-right: 10px;">
                    <!-- Items injected here -->
                </div>

                <button type="submit" class="btn-submit-order">Place Order</button>
                <button type="button" onclick="closeCheckout()" style="width:100%; border:none; background:none; padding: 1rem; color: var(--text-muted); font-weight: 800; cursor: pointer; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 0.1em; margin-top: 0.5rem;">Cancel & Go Back</button>
            </form>
        </div>
    </div>

    <script>
        lucide.createIcons();
        let cart = {};

        function filterMenu(type, btn) {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            
            document.querySelectorAll('.category-section').forEach(g => {
                g.style.display = (type === 'all' || g.dataset.category === type) ? 'block' : 'none';
            });
        }

        function addToCart(id, name, price) {
            if(cart[id]) cart[id].qty++;
            else cart[id] = { name: name, price: price, qty: 1 };
            
            updateUI();
            
            // Pop animation on cart bar
            const bar = document.getElementById('cartBar');
            bar.style.transform = 'translateX(-50%) scale(1.08)';
            setTimeout(() => bar.style.transform = 'translateX(-50%) scale(1)', 150);
        }

        function updateUI() {
            let total = 0;
            let count = 0;
            for(let id in cart) {
                total += cart[id].price * cart[id].qty;
                count += cart[id].qty;
            }
            
            document.getElementById('cartTotal').innerText = '₱' + total.toLocaleString(undefined, {minimumFractionDigits: 2});
            document.getElementById('cartCount').innerText = count + (count === 1 ? ' item' : ' items') + ' selected';
            
            if(count > 0) document.getElementById('cartBar').classList.add('active');
            else document.getElementById('cartBar').classList.remove('active');
        }

        function openCheckout() {
            const summary = document.getElementById('orderSummary');
            summary.innerHTML = '';
            let total = 0;
            
            for(let id in cart) {
                const item = cart[id];
                const sub = item.price * item.qty;
                total += sub;
                summary.innerHTML += `
                    <div class="order-row">
                        <span>${item.qty}x ${item.name}</span>
                        <span>₱${sub.toLocaleString(undefined, {minimumFractionDigits: 2})}</span>
                    </div>
                `;
            }
            
            summary.innerHTML += `
                <div class="order-row" style="margin-top:1rem; border-top:1px solid var(--border); padding-top:1rem; font-size:1.4rem; color: var(--accent); border-bottom: none;">
                    <span>Total Due</span>
                    <span>₱${total.toLocaleString(undefined, {minimumFractionDigits: 2})}</span>
                </div>
            `;
            
            document.getElementById('cartData').value = JSON.stringify(cart);
            document.getElementById('checkoutModal').classList.add('active');
        }

        function closeCheckout() {
            document.getElementById('checkoutModal').classList.remove('active');
        }

        // Radio button interactivity
        document.querySelectorAll('input[name="payment_method"]').forEach(input => {
            input.addEventListener('change', function() {
                document.querySelectorAll('input[name="payment_method"]').forEach(i => {
                    i.parentElement.style.borderColor = 'var(--border)';
                    i.parentElement.style.background = 'transparent';
                    i.parentElement.style.color = 'var(--text-muted)';
                    i.parentElement.style.transform = 'scale(1)';
                });
                if(this.checked) {
                    this.parentElement.style.borderColor = 'var(--accent)';
                    this.parentElement.style.background = 'var(--accent-glass)';
                    this.parentElement.style.color = 'var(--accent)';
                    this.parentElement.style.transform = 'scale(1.05)';
                }
            });
        });
        // Initial state
        document.querySelector('input[name="payment_method"]:checked').dispatchEvent(new Event('change'));
    </script>
</body>
</html>

