<x-app-layout>
    @section('header_title', 'Menu')

    <style>
        .pos-container {
            display: grid;
            grid-template-columns: 1fr 420px;
            gap: 2.5rem;
            height: calc(100vh - 120px);
            max-width: 1600px;
            margin: 0 auto;
        }

        /* Menu Side */
        .menu-side { 
            overflow-y: auto; 
            padding-right: 1.5rem; 
            padding-bottom: 3rem;
            scrollbar-width: thin;
            scrollbar-color: rgba(123, 91, 42, 0.1) transparent;
        }

        .category-header {
            margin: 2.5rem 0 1.5rem;
            display: flex;
            align-items: center;
            gap: 1.25rem;
        }

        .category-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem; 
            font-weight: 900; 
            color: #2D1B0E;
            white-space: nowrap;
        }

        .category-line {
            height: 2px;
            flex: 1;
            background: linear-gradient(to right, rgba(123, 91, 42, 0.15), transparent);
            border-radius: 2px;
        }

        .item-grid {
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); 
            gap: 1.5rem;
        }

        .menu-item {
            background: #ffffff; 
            border: 1px solid rgba(123, 91, 42, 0.08);
            border-radius: 28px; 
            padding: 1.25rem; 
            cursor: pointer; 
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex; 
            flex-direction: column; 
            position: relative;
            box-shadow: 0 10px 30px -10px rgba(74, 53, 32, 0.08);
        }

        .menu-item:hover { 
            border-color: #C89B4E; 
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -12px rgba(74, 53, 32, 0.15);
        }

        .item-img-container {
            width: 100%; 
            height: 180px; 
            background: #FAF5ED;
            border-radius: 20px; 
            margin-bottom: 1rem; 
            overflow: hidden;
            position: relative;
        }

        .item-img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .menu-item:hover .item-img-container img {
            transform: scale(1.1);
        }

        .item-name {
            font-size: 1rem;
            font-weight: 800;
            color: #2D1B0E;
            text-align: center;
        }

        .item-price {
            font-size: 1.1rem;
            font-weight: 900;
            color: #7B5B2A;
            text-align: center;
            margin-top: 0.15rem;
        }

        .add-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(123, 91, 42, 0.9);
            backdrop-filter: blur(4px);
            color: white;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            font-weight: 400;
            z-index: 20;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transition: all 0.3s;
            opacity: 0;
            transform: scale(0.8);
        }

        .menu-item:hover .add-badge {
            opacity: 1;
            transform: scale(1) rotate(90deg);
            background: #7B5B2A;
        }

        .sold-out-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #c0392b;
            color: white;
            padding: 5px 12px;
            border-radius: 12px;
            font-size: 0.65rem;
            font-weight: 900;
            z-index: 20;
            letter-spacing: 0.05em;
        }

        .is-sold-out {
            opacity: 0.55;
            filter: grayscale(0.8);
            cursor: not-allowed !important;
        }
        .is-sold-out:hover {
            transform: none !important;
            box-shadow: 0 10px 30px -10px rgba(74, 53, 32, 0.08) !important;
        }

        /* Cart Side */
        .cart-side {
            background: #ffffff;
            border: 1px solid rgba(123, 91, 42, 0.1);
            border-radius: 32px; 
            display: flex; 
            flex-direction: column;
            overflow: hidden; 
            height: 100%;
            box-shadow: 0 15px 45px -10px rgba(74, 53, 32, 0.1);
        }

        .cart-header { 
            padding: 2rem; 
            background: #FAF5ED;
            border-bottom: 1px solid rgba(123, 91, 42, 0.08); 
            font-weight: 900; 
            font-size: 1.35rem; 
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #2D1B0E;
            font-family: 'Playfair Display', serif;
        }

        .cart-header .item-count-badge {
            background: #7B5B2A;
            color: white;
            font-size: 0.8rem;
            padding: 4px 10px;
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            font-weight: 800;
        }

        .cart-items { 
            flex: 1; 
            overflow-y: auto; 
            padding: 1.5rem 2rem;
            scrollbar-width: thin;
        }

        .cart-item {
            display: flex; 
            justify-content: space-between; 
            align-items: center;
            padding: 1.25rem; 
            background: #ffffff;
            border: 1px solid rgba(123, 91, 42, 0.06); 
            border-radius: 20px; 
            margin-bottom: 1rem;
            transition: all 0.3s;
        }

        .cart-item:hover {
            border-color: rgba(123, 91, 42, 0.2);
            background: #FAF5ED;
        }

        .qty-controls {
            display: flex; 
            align-items: center; 
            gap: 10px;
            background: #FAF5ED; 
            border-radius: 12px; 
            padding: 4px 6px;
        }

        .qty-btn { 
            background: #ffffff; 
            border: 1px solid rgba(123, 91, 42, 0.1); 
            color: #7B5B2A; 
            cursor: pointer; 
            width: 28px; 
            height: 28px; 
            font-weight: 900; 
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .qty-btn:hover {
            background: #7B5B2A;
            color: white;
            border-color: #7B5B2A;
        }

        .cart-footer { 
            padding: 2rem; 
            background: #FAF5ED;
            border-top: 1px solid rgba(123, 91, 42, 0.1); 
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-bottom: 1.5rem;
        }

        .total-label {
            font-size: 0.95rem;
            font-weight: 700;
            color: #8B7355;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .total-value {
            font-size: 2rem;
            font-weight: 900;
            color: #7B5B2A;
            letter-spacing: -0.03em;
        }

        .checkout-btn {
            background: #7B5B2A; 
            color: #fff; 
            font-weight: 800;
            font-size: 1.1rem;
            width: 100%; 
            padding: 1.25rem; 
            border: none; 
            border-radius: 18px; 
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 25px -5px rgba(123, 91, 42, 0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .checkout-btn:not(:disabled):hover {
            background: #4A3520;
            transform: translateY(-2px);
            box-shadow: 0 15px 30px -5px rgba(74, 53, 32, 0.45);
        }

        .checkout-btn:disabled { 
            background: #E5E1D8; 
            color: #A6A29A;
            cursor: not-allowed; 
            box-shadow: none;
        }

        .empty-cart-state {
            text-align: center; 
            padding: 4rem 1rem;
        }

        .empty-icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            opacity: 0.2;
        }

        .empty-title {
            font-weight: 800;
            color: #2D1B0E;
            font-size: 1.15rem;
            margin-bottom: 0.5rem;
        }

        .empty-desc {
            color: #8B7355;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        @media (max-width: 1200px) {
            .pos-container { grid-template-columns: 1fr; height: auto; }
            .cart-side { min-height: 700px; }
        }
    </style>

    <div class="pos-container">
        <!-- MENU -->
        <div class="menu-side">
            @forelse($categories as $category => $items)
                <div class="category-header">
                    <h2 class="category-title">{{ $category }}</h2>
                    <div class="category-line"></div>
                </div>
                <div class="item-grid">
                    @foreach($items as $item)
                        @php
                            $currentStock = $item->ingredient_id ? ($item->ingredient->current_stock ?? 0) : $item->stock;
                            $isSoldOut = $currentStock <= 0;
                        @endphp
                        <div class="menu-item {{ $isSoldOut ? 'is-sold-out' : '' }}" 
                             @if(!$isSoldOut) onclick="addToCart({{ $item->id }}, '{{ addslashes($item->item_name) }}', {{ $item->price }})" @endif>
                            
                            @if($isSoldOut)
                                <div class="sold-out-badge">SOLD OUT</div>
                            @else
                                <div class="add-badge">+</div>
                            @endif

                            <div class="item-img-container">
                                @if($item->image_path)
                                    <img src="{{ asset('storage/'.$item->image_path) }}" alt="{{ $item->item_name }}">
                                @else
                                    <div style="font-size: 3rem; opacity: 0.2;">🍲</div>
                                @endif
                            </div>
                            <div class="item-name">{{ $item->item_name }}</div>
                            <div class="item-price">₱{{ number_format($item->price, 2) }}</div>
                        </div>
                    @endforeach
                </div>
            @empty
                <div style="padding: 6rem 2rem; text-align: center; background: #ffffff; border-radius: 32px; border: 1.5px dashed rgba(123,91,42,0.15);">
                    <div style="font-size: 4rem; margin-bottom: 1.5rem; opacity: 0.15;">🍽️</div>
                    <h3 style="font-family: 'Playfair Display', serif; font-size: 1.75rem; font-weight: 900; color: #2D1B0E; margin-bottom: 0.75rem;">Menu under refinement</h3>
                    <p style="color: #8B7355; max-width: 320px; margin: 0 auto;">We're currently updating our selection to bring you the best flavors. Check back shortly!</p>
                </div>
            @endforelse
        </div>

        <!-- CART -->
        <div class="cart-side">
            <div class="cart-header">
                <span>Order Summary</span>
                <span id="item-count" class="item-count-badge">0 items</span>
            </div>
            
            <div class="cart-items" id="cart-container">
                <div class="empty-cart-state">
                    <div class="empty-icon">🍽️</div>
                    <div class="empty-title">Your cart is empty</div>
                    <div class="empty-desc">Add some delicious items from the menu to get started!</div>
                </div>
            </div>

            <div class="cart-footer">
                <div class="total-row">
                    <span class="total-label">Total</span>
                    <span class="total-value" id="cart-total">₱0.00</span>
                </div>
                
                <button class="checkout-btn" id="checkout-btn" onclick="submitOrder()" disabled>
                    <span>Place Order</span>
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
                </button>
            </div>
        </div>
    </div>

    <script>
        let cart = [];

        function addToCart(id, name, price) {
            let existing = cart.find(i => i.id === id);
            if (existing) existing.qty++;
            else cart.push({ id, name, price, qty: 1 });
            renderCart();
        }

        function updateQty(id, delta) {
            let item = cart.find(i => i.id === id);
            if (!item) return;
            item.qty += delta;
            if (item.qty <= 0) cart = cart.filter(i => i.id !== id);
            renderCart();
        }

        function renderCart() {
            const container = document.getElementById('cart-container');
            const totalEl = document.getElementById('cart-total');
            const countEl = document.getElementById('item-count');
            const btn = document.getElementById('checkout-btn');

            const totalItems = cart.reduce((s, i) => s + i.qty, 0);
            countEl.innerText = `${totalItems} ${totalItems === 1 ? 'item' : 'items'}`;

            if (cart.length === 0) {
                container.innerHTML = `
                <div class="empty-cart-state">
                    <div class="empty-icon">🍽️</div>
                    <div class="empty-title">Your cart is empty</div>
                    <div class="empty-desc">Add some delicious items from the menu to get started!</div>
                </div>`;
                totalEl.innerText = '₱0.00';
                btn.disabled = true;
                return;
            }

            let html = '';
            let total = 0;
            cart.forEach(item => {
                let subtotal = item.price * item.qty;
                total += subtotal;
                html += `
                    <div class="cart-item">
                        <div style="flex: 1;">
                            <div style="font-weight:800; margin-bottom:4px; color: #2D1B0E; font-size: 1rem;">${item.name}</div>
                            <div style="font-size:0.85rem; color: #8B7355; font-weight: 600;">₱${item.price.toFixed(2)}</div>
                        </div>
                        <div style="display:flex; align-items:center; gap:12px;">
                            <div class="qty-controls">
                                <button class="qty-btn" onclick="updateQty(${item.id}, -1)">–</button>
                                <span style="font-size:0.95rem; font-weight:900; width:22px; text-align:center; color: #2D1B0E;">${item.qty}</span>
                                <button class="qty-btn" onclick="updateQty(${item.id}, 1)">+</button>
                            </div>
                            <div style="font-weight:900; width:80px; text-align:right; color: #7B5B2A; font-size: 1rem;">₱${subtotal.toFixed(2)}</div>
                        </div>
                    </div>
                `;
            });
            container.innerHTML = html;
            totalEl.innerText = `₱${total.toFixed(2)}`;
            btn.disabled = false;
        }

        function submitOrder() {
            if (cart.length === 0) return;

            const btn = document.getElementById('checkout-btn');
            btn.disabled = true;
            btn.innerHTML = '<span>Processing...</span>';

            fetch('{{ route("customer.orders.store") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ items: cart })
            }).then(r => {
                return r.json().then(data => {
                    if (!r.ok) throw new Error(data.message || 'Server Error');
                    return data;
                });
            }).then(d => {
                if(d.success) {
                    const total = cart.reduce((s, i) => s + (i.price * (i.qty || 1)), 0);
                    alert('Order Placed Successfully!\nTotal Amount: ₱' + total.toFixed(2) + '\n\nPlease proceed to Cashier 1 for payment and pickup.');
                    cart = [];
                    renderCart();
                    window.location.href = "{{ route('customer.orders') }}";
                } else {
                    alert('Failed: ' + (d.message || 'Unknown error'));
                }
            }).catch(e => alert('Order Error: ' + e.message))
            .finally(() => { 
                btn.innerHTML = '<span>Place Order</span><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>'; 
                renderCart(); 
            });
        }
    </script>
</x-app-layout>
