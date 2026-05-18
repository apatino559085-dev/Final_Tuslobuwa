<x-app-layout>
    @section('header_title', 'POS Terminal')

    <style>
        .cashier-layout { display: grid; grid-template-columns: 1fr 400px; gap: 2rem; height: calc(100vh - 150px); max-width: 1600px; margin: 0 auto; }
        .left-pane { display: flex; flex-direction: column; overflow: hidden; background: var(--bg-panel); backdrop-filter: blur(var(--glass-blur)); border: 1px solid var(--border-color); border-radius: 35px; padding: 2rem; box-shadow: var(--shadow-premium); }
        
        .pos-tabs { display: flex; gap: 1.5rem; margin-bottom: 2rem; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem; }
        .pos-tab { background: transparent; border: none; font-size: 1.1rem; font-weight: 800; color: var(--text-muted); cursor: pointer; padding: 0.5rem 1.5rem; position: relative; transition: 0.3s; }
        .pos-tab:hover { color: var(--text-main); }
        .pos-tab.active { color: var(--accent); }
        .pos-tab.active::after { content: ''; position: absolute; bottom: -1rem; left: 0; width: 100%; height: 4px; background: var(--accent); border-radius: 4px 4px 0 0; }
        
        .menu-items-area { overflow-y: auto; padding-right: 1rem; scrollbar-width: none; flex: 1; }
        .menu-items-area::-webkit-scrollbar { display: none; }
        
        .active-orders-area { overflow-y: auto; padding-right: 1rem; scrollbar-width: none; flex: 1; display: none; }
        .active-orders-area::-webkit-scrollbar { display: none; }
        
        .order-list-card { 
            background: white; border: 1px solid var(--border-color); border-radius: 24px; 
            padding: 1.5rem; margin-bottom: 1.25rem; display: flex; justify-content: space-between; 
            align-items: center; transition: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .order-list-card:hover { transform: translateX(5px); border-color: var(--accent); box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .order-list-info h4 { margin: 0 0 0.5rem; font-family: 'Playfair Display', serif; font-weight: 900; color: var(--text-main); font-size: 1.25rem; }
        .order-list-meta { font-size: 0.85rem; color: var(--text-muted); font-weight: 600; display: flex; gap: 15px; }
        
        .status-badge { display: inline-block; padding: 6px 14px; border-radius: 10px; font-size: 0.7rem; font-weight: 800; text-transform: uppercase; margin-top: 0.75rem; letter-spacing: 0.05em; }
        .s-pending { background: #F3F4F6; color: #4B5563; }
        .s-preparing { background: #FEF3C7; color: #92400E; }
        .s-ready { background: #DBEAFE; color: #1E40AF; }
        .s-served { background: #D1FAE5; color: #065F46; }
        
        .btn-pay-order { 
            background: var(--accent); 
            color: #FAF7F2; 
            border: none; 
            padding: 0.8rem 1.8rem; 
            border-radius: 16px; 
            font-weight: 800; 
            cursor: pointer; 
            transition: 0.3s; 
            box-shadow: 0 8px 20px var(--accent-glow); 
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-size: 0.75rem;
        }
        .btn-pay-order:hover { 
            transform: translateY(-2px); 
            filter: brightness(1.1);
            box-shadow: 0 12px 25px var(--accent-glow); 
        }

        .cat-btn {
            padding: 0.75rem 1.5rem; background: white; border: 1px solid var(--border-color);
            border-radius: 14px; color: var(--text-muted); font-size: 0.85rem; font-weight: 700;
            cursor: pointer; margin-right: 0.6rem; transition: all 0.3s;
        }
        .cat-btn:hover { border-color: var(--accent); color: var(--text-main); transform: translateY(-2px); }
        .cat-btn.active { background: var(--accent); color: white; border-color: var(--accent); box-shadow: 0 8px 20px rgba(141, 103, 50, 0.2); }

        .menu-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 1.25rem; margin-top: 1.5rem; }
        .item-card {
            background: white; border: 1px solid var(--border-color);
            border-radius: 24px; padding: 1.25rem; cursor: pointer; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); position: relative;
            display: flex; flex-direction: column; align-items: center; text-align: center;
        }
        .item-card:hover { border-color: var(--accent); transform: translateY(-8px); box-shadow: 0 20px 40px -10px rgba(141, 103, 50, 0.15); }
        .is-sold-out { opacity: 0.5; filter: grayscale(1); cursor: not-allowed !important; }
        .sold-out-badge {
            position: absolute; top: 12px; right: 12px; background: #E11D48; color: white;
            padding: 4px 10px; border-radius: 8px; font-size: 0.65rem; font-weight: 900; z-index: 5;
        }
        .item-img {
            width: 100%; height: 110px; background: var(--bg-dark); border-radius: 18px;
            overflow: hidden; margin-bottom: 1rem; display: flex; align-items: center; justify-content: center;
        }
        .item-img img { width: 100%; height: 100%; object-fit: cover; transition: 0.5s; }
        .item-card:hover .item-img img { transform: scale(1.1); }
        .item-name { font-weight: 800; color: var(--text-main); font-size: 1rem; margin-bottom: 4px; }
        .item-meta { font-size: 0.75rem; color: var(--text-muted); font-weight: 600; margin-bottom: 8px; }
        .item-price { color: var(--accent); font-weight: 900; font-size: 1.1rem; }
        
        /* Order Pane */
        .order-pane {
            background: var(--bg-panel); backdrop-filter: blur(var(--glass-blur)); border: 1px solid var(--border-color);
            border-radius: 35px; display: flex; flex-direction: column; box-shadow: var(--shadow-premium);
        }
        .order-header { padding: 2rem; border-bottom: 1px solid var(--border-color); font-family: 'Playfair Display', serif; font-weight: 900; color: var(--text-main); font-size: 1.25rem; }
        #order-items-container { flex: 1; overflow-y: auto; padding: 1.5rem 2rem; }
        .order-row {
            display: flex; justify-content: space-between; align-items: center;
            padding: 1rem 0; border-bottom: 1px solid var(--border-color); font-size: 0.95rem;
        }
        .order-qty-controls { display: flex; align-items: center; gap: 10px; }
        .qty-btn {
            width: 28px; height: 28px; border-radius: 8px; border: 1px solid var(--border-color);
            background: white; cursor: pointer; font-weight: 800; font-size: 1rem;
            display: flex; align-items: center; justify-content: center; transition: 0.3s;
        }
        .qty-btn:hover { background: var(--accent); color: white; border-color: var(--accent); }
        
        .checkout-footer { padding: 2rem; background: rgba(141, 103, 50, 0.03); border-top: 1px solid var(--border-color); border-radius: 0 0 35px 35px; }
        .total-box { display: flex; justify-content: space-between; font-size: 1.75rem; font-weight: 900; margin-bottom: 1.5rem; color: var(--text-main); letter-spacing: -0.02em; }
        .total-box span:last-child { color: var(--accent); }

        /* Payment Method */
        .payment-methods { display: flex; gap: 0.75rem; margin-bottom: 1.5rem; }
        .pay-btn {
            flex: 1; padding: 0.75rem; border-radius: 14px; border: 1px solid var(--border-color);
            background: white; font-weight: 800; font-size: 0.8rem; cursor: pointer; transition: 0.3s;
            text-align: center; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em;
        }
        .pay-btn:hover { border-color: var(--accent); color: var(--accent); }
        .pay-btn.active { background: var(--accent); color: white; border-color: var(--accent); box-shadow: 0 8px 20px rgba(141, 103, 50, 0.2); }
        .pay-btn.gcash.active { background: #2563EB; border-color: #2563EB; }
        .pay-btn.maya.active { background: #059669; border-color: #059669; }

        .input-text {
            width: 100%; background: white; border: 1px solid var(--border-color);
            border-radius: 14px; padding: 1rem; color: var(--text-main); text-align: right;
            margin-bottom: 1rem; font-family: inherit; font-size: 1.1rem; font-weight: 800;
        }
        .input-text:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 4px var(--accent-glass); }
        .btn-main {
            width: 100%; padding: 1.1rem; border-radius: 16px; font-weight: 900; border: none;
            cursor: pointer; margin-bottom: 0.5rem; background: var(--accent); color: white;
            font-size: 1.1rem; text-transform: uppercase; letter-spacing: 0.1em; transition: 0.3s;
            box-shadow: 0 10px 25px var(--accent-glow);
        }
        .btn-main:hover { transform: translateY(-3px); box-shadow: 0 15px 35px var(--accent-glow); filter: brightness(1.1); }
        .btn-secondary { width: 100%; padding: 0.9rem; border-radius: 16px; font-weight: 800; background: transparent; border: 1px solid var(--border-color); color: var(--text-muted); cursor: pointer; transition: 0.3s; }
        .btn-secondary:hover { background: #FDFBFA; color: var(--text-main); border-color: var(--accent); }
        /* Receipt Modal Premium */
        .receipt-overlay {
            position: fixed; inset: 0; background: rgba(34, 23, 11, 0.4);
            backdrop-filter: blur(8px); display: none; align-items: center; justify-content: center; z-index: 1000;
        }
        .receipt-box {
            background: white; border-radius: 35px; width: 420px; max-height: 90vh;
            overflow-y: auto; box-shadow: 0 40px 100px rgba(0,0,0,0.3);
            animation: modalScale 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .receipt-content { padding: 3rem; }
        .receipt-header { text-align: center; margin-bottom: 2.5rem; padding-bottom: 1.5rem; border-bottom: 2px dashed var(--border-color); }
        .receipt-header h3 { font-family: 'Playfair Display', serif; font-size: 1.75rem; font-weight: 900; color: var(--text-main); }
        .receipt-header p { font-size: 0.85rem; color: var(--text-muted); margin-top: 0.5rem; font-weight: 600; }
        .receipt-items { margin-bottom: 1.5rem; }
        .receipt-item { display: flex; justify-content: space-between; padding: 0.6rem 0; font-size: 0.95rem; font-weight: 600; color: var(--text-main); }
        .receipt-divider { border-top: 1px dashed var(--border-color); margin: 1rem 0; }
        .receipt-total { display: flex; justify-content: space-between; font-weight: 900; font-size: 1.5rem; margin: 1rem 0; color: var(--text-main); }
        .receipt-meta { font-size: 0.8rem; color: var(--text-muted); text-align: center; margin-top: 2rem; padding-top: 1.5rem; border-top: 2px dashed var(--border-color); font-weight: 600; }
        .receipt-actions { display: flex; gap: 1rem; padding: 0 3rem 3rem; }
        .receipt-btn {
            flex: 1; padding: 1rem; border-radius: 16px; font-weight: 800;
            cursor: pointer; font-size: 0.9rem; border: none; transition: 0.3s;
            text-transform: uppercase; letter-spacing: 0.05em;
        }
        .btn-print { background: var(--accent); color: white; box-shadow: 0 8px 20px rgba(141, 103, 50, 0.2); }
        .btn-close-receipt { background: #F3F4F6; color: #4B5563; }
        .btn-print:hover { transform: translateY(-2px); box-shadow: 0 12px 25px rgba(141, 103, 50, 0.3); }
        .btn-close-receipt:hover { background: #E5E7EB; }
        /* Pagination Premium Styling */
        .pagination-area { margin-top: 2rem; display: flex; justify-content: center; width: 100%; }
        .pagination-area nav { display: flex; list-style: none; gap: 8px; align-items: center; }
        .pagination-area .pagination { display: flex; gap: 8px; list-style: none; padding: 0; margin: 0; }
        .pagination-area .page-item { display: inline-block; }
        .pagination-area .page-link, .pagination-area .page-item span, .pagination-area .page-item a {
            display: flex; align-items: center; justify-content: center;
            min-width: 40px; height: 40px; padding: 0 12px;
            background: white; border: 1.5px solid var(--border-color);
            border-radius: 12px; color: var(--text-muted);
            font-weight: 800; font-size: 0.8rem; text-decoration: none;
            transition: all 0.3s;
        }
        .pagination-area .page-item.active span, .pagination-area .page-item.active a {
            background: var(--accent); color: white; border-color: var(--accent);
        }
        .pagination-area .page-item:not(.active):not(.disabled) a:hover {
            border-color: var(--accent); color: var(--accent);
        }
        .pagination-area .page-item.disabled span { opacity: 0.4; }
        .pagination-area .hidden { display: none; }
        .pagination-area svg { width: 16px; height: 16px; }
    </style>

    <div class="cashier-layout" style="grid-template-columns: 1fr;">
        <div class="left-pane">
            <div class="pos-tabs">
                <button class="pos-tab active">Active Tables / QR Orders</button>
            </div>

            <div class="active-orders-area" style="display: block;">
                @forelse($activeOrders as $order)
                    <div class="order-list-card">
                        <div class="order-list-info">
                            <h4>Order #{{ str_pad($order->order_id, 5, '0', STR_PAD_LEFT) }} <span style="color: var(--text-muted); font-size: 0.8rem; font-weight: normal; margin-left: 10px;">Table: {{ $order->table_number }}</span></h4>
                            <div class="order-list-meta" style="margin-bottom: 1rem;">
                                {{ $order->items->sum('quantity') }} items &bull; ₱{{ number_format($order->total_amount, 2) }}
                            </div>
                            <div class="order-items-preview" style="font-size: 0.75rem; color: var(--text-secondary); background: rgba(92,58,33,0.03); padding: 10px 15px; border-radius: 12px; border: 1px dashed var(--border);">
                                <ul style="list-style: none; padding: 0; margin: 0;">
                                    @foreach($order->items as $item)
                                        <li style="display: flex; justify-content: space-between; margin-bottom: 2px;">
                                            <span>{{ $item->quantity }}x {{ $item->product->name ?? 'Unknown' }}</span>
                                            <span style="font-weight: 700;">₱{{ number_format($item->subtotal, 2) }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            <div style="display: flex; align-items: center; gap: 8px; margin-top: 0.5rem;">
                                <div class="status-badge s-{{ $order->status }}">{{ $order->status }}</div>
                                <span style="font-size: 0.7rem; font-weight: 800; color: var(--accent); background: rgba(123,91,42,0.1); padding: 2px 8px; border-radius: 6px; text-transform: uppercase;">
                                    @if($order->payment_method === 'cash')
                                        <img src="https://www.bing.com/th/id/OIP.CbsewaWg1HV32BFwpWO8cgHaF7?w=193&h=154&c=8&rs=1&qlt=90&o=6&dpr=1.2&pid=3.1&rm=2" style="width: 14px; height: 14px; object-fit: contain; margin-right: 4px;"> Cash
                                    @elseif($order->payment_method === 'gcash')
                                        <img src="https://tse1.mm.bing.net/th/id/OIP.MJWGcNqXwA4r4nOkF0cuFAHaGL?rs=1&pid=ImgDetMain&o=7&rm=3" style="width: 20px; height: 20px; object-fit: contain; margin-right: 4px;"> GCash
                                    @else
                                        <img src="https://cdn.manilastandard.net/wp-content/uploads/2025/02/maya-logo-black.png" style="width: 20px; height: 20px; object-fit: contain; margin-right: 4px;"> Maya
                                    @endif
                                </span>
                            </div>
                        </div>
                        <div>
                            @if(in_array($order->status, ['pending', 'preparing', 'ready', 'served']))
                                <button class="btn-pay-order" onclick="openPaymentModal({{ $order->order_id }}, {{ $order->total_amount }})">Receive Payment</button>
                            @endif
                        </div>
                    </div>
                @empty
                    <div style="text-align: center; padding: 4rem; color: var(--text-muted);">
                        <div style="font-size: 3rem; opacity: 0.2; margin-bottom: 1rem;">🍽️</div>
                        <p style="font-weight: 700;">No active orders from customers yet.</p>
                    </div>
                @endforelse

                <div style="margin-top: 2rem;">
                    {{ $activeOrders->links() }}
                </div>
            </div>
        </div>
    </div>

    {{-- RECEIPT MODAL --}}
    <div class="receipt-overlay" id="receipt-modal">
        <div class="receipt-box">
            <div class="receipt-content" id="receipt-content">
                <div class="receipt-header">
                    <div style="font-size: 1.5rem;">🥘</div>
                    <h3>Tuslob Buwa</h3>
                    <p>Matina Pangi, Davao City</p>
                    <p id="receipt-date"></p>
                </div>
                <div class="receipt-items" id="receipt-items"></div>
                <div class="receipt-divider"></div>
                <div class="receipt-total">
                    <span>TOTAL</span>
                    <span id="receipt-total-amount"></span>
                </div>
                <div style="font-size: 0.82rem;">
                    <div class="cash-row"><span>Payment Method</span><span id="receipt-method" style="font-weight:700;"></span></div>
                    <div class="cash-row" id="receipt-cash-row"><span>Cash Received</span><span id="receipt-cash"></span></div>
                    <div class="cash-row" id="receipt-change-row"><span>Change</span><span id="receipt-change" style="font-weight:700;"></span></div>
                </div>
                <div class="receipt-meta">
                    <div>Order #<span id="receipt-order-id"></span></div>
                    <div>Cashier: <span id="receipt-cashier"></span></div>
                    <div style="margin-top: 0.5rem;">Thank you for your purchase! 🙏</div>
                </div>
            </div>
            <div class="receipt-actions">
                <button class="receipt-btn" onclick="closeReceipt()" style="background: rgba(123,91,42,0.06); color: var(--text-main);">Close</button>
                <button class="receipt-btn" onclick="printReceipt()" style="background: var(--accent); color: white; box-shadow: 0 4px 12px rgba(123,91,42,0.2);">🖨️ Print</button>
            </div>
        </div>
    </div>

    {{-- PAYMENT MODAL FOR ACTIVE ORDERS --}}
    <div class="receipt-overlay" id="payment-modal">
        <div class="receipt-box" style="width: 400px;">
            <div class="receipt-content">
                <div class="receipt-header">
                    <h3>Receive Payment</h3>
                    <p>Order #<span id="pay-order-id-display"></span></p>
                </div>
                
                <form id="payment-form" method="POST">
                    @csrf
                    @method('PATCH')
                    
                    <div style="text-align: center; margin-bottom: 1.5rem;">
                        <span style="font-size: 0.8rem; color: var(--text-muted); font-weight: 700; display: block; margin-bottom: 0.5rem;">AMOUNT DUE</span>
                        <span style="font-size: 2rem; font-weight: 900; color: var(--accent);" id="pay-amount-display"></span>
                    </div>

                    <div class="payment-methods" style="margin-bottom: 1.5rem;">
                        <button type="button" class="pay-btn active" onclick="setModalPayment('cash', this)">
                            <img src="https://www.bing.com/th/id/OIP.CbsewaWg1HV32BFwpWO8cgHaF7?w=193&h=154&c=8&rs=1&qlt=90&o=6&dpr=1.2&pid=3.1&rm=2" style="width: 20px; height: 20px; object-fit: contain; vertical-align: middle; margin-right: 6px;"> Cash
                        </button>
                        <button type="button" class="pay-btn gcash" onclick="setModalPayment('gcash', this)">
                            <img src="https://tse1.mm.bing.net/th/id/OIP.MJWGcNqXwA4r4nOkF0cuFAHaGL?rs=1&pid=ImgDetMain&o=7&rm=3" style="width: 25px; height: 25px; object-fit: contain; vertical-align: middle; margin-right: 6px;"> GCash
                        </button>
                        <button type="button" class="pay-btn maya" onclick="setModalPayment('maya', this)">
                            <img src="https://cdn.manilastandard.net/wp-content/uploads/2025/02/maya-logo-black.png" style="width: 25px; height: 25px; object-fit: contain; vertical-align: middle; margin-right: 6px;"> Maya
                        </button>
                    </div>
                    
                    <div id="cash-calculator-section">
                        <div style="margin-bottom: 1rem;">
                            <label style="font-size: 0.7rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 0.5rem;">Cash Received</label>
                            <input type="number" id="cash-received-input" class="input-text" placeholder="0.00" oninput="calculateChange()" step="0.01">
                        </div>
                        <div style="background: var(--accent-glass); padding: 1rem; border-radius: 14px; text-align: center; margin-bottom: 1.5rem;">
                            <span style="font-size: 0.7rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; display: block; margin-bottom: 0.25rem;">Change (Sukli)</span>
                            <span style="font-size: 1.5rem; font-weight: 900; color: #16A34A;" id="change-display">₱0.00</span>
                        </div>
                    </div>

                    <input type="hidden" name="payment_method" id="modal-payment-method" value="cash">

                    <button type="submit" class="btn-main">Confirm Payment</button>
                    <button type="button" class="btn-secondary" onclick="closePaymentModal()" style="margin-top: 0.5rem; width: 100%;">Cancel</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        let cart = [];
        let paymentMethod = 'cash';

        // Auto-switch tab based on URL param
        window.addEventListener('load', () => {
            const urlParams = new URLSearchParams(window.location.search);
            if(urlParams.get('tab') === 'active') {
                const tabBtn = document.querySelector('button[onclick="switchTab(\'active\')"]');
                if(tabBtn) switchTab('active', tabBtn);
            }
        });

        function switchTab(tabId, btn) {
            document.querySelectorAll('.pos-tab').forEach(b => b.classList.remove('active'));
            if(btn) {
                btn.classList.add('active');
            } else if(event) {
                event.currentTarget.classList.add('active');
            }
            
            document.getElementById('tab-menu').style.display = 'none';
            document.getElementById('tab-active').style.display = 'none';
            
            if(tabId === 'menu') {
                document.getElementById('tab-menu').style.display = 'block';
            } else {
                document.getElementById('tab-active').style.display = 'block';
            }
        }

        let currentOrderTotal = 0;

        function openPaymentModal(orderId, amount) {
            currentOrderTotal = parseFloat(amount);
            document.getElementById('pay-order-id-display').innerText = orderId;
            document.getElementById('pay-amount-display').innerText = '₱' + currentOrderTotal.toFixed(2);
            document.getElementById('payment-form').action = `/cashier/order/${orderId}/pay`;
            
            // Reset modal
            document.getElementById('cash-received-input').value = '';
            document.getElementById('change-display').innerText = '₱0.00';
            
            const cashBtn = document.querySelector('#payment-modal .pay-btn');
            setModalPayment('cash', cashBtn);
            
            document.getElementById('payment-modal').style.display = 'flex';
        }

        function calculateChange() {
            const received = parseFloat(document.getElementById('cash-received-input').value) || 0;
            const change = received - currentOrderTotal;
            const display = document.getElementById('change-display');
            
            if (change >= 0) {
                display.innerText = '₱' + change.toFixed(2);
                display.style.color = '#16A34A';
            } else {
                display.innerText = '₱0.00';
                display.style.color = '#E11D48';
            }
        }

        function closePaymentModal() {
            document.getElementById('payment-modal').style.display = 'none';
        }

        function setModalPayment(method, btn) {
            document.getElementById('modal-payment-method').value = method;
            document.querySelectorAll('#payment-modal .pay-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            
            // Show/Hide calculator based on payment method
            const calc = document.getElementById('cash-calculator-section');
            if (method === 'cash') {
                calc.style.display = 'block';
            } else {
                calc.style.display = 'none';
            }
        }

        function setPayment(method, btn) {
            paymentMethod = method;
            document.querySelectorAll('.checkout-footer .pay-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        }


        function addToCart(id, name, price) {
            const existing = cart.find(i => i.product_id === id);
            if (existing) { existing.quantity++; }
            else { cart.push({ product_id: id, name, price, quantity: 1 }); }
            renderCart();
        }

        function renderCart() {
            const container = document.getElementById('order-items-container');
            if(cart.length === 0) {
                container.innerHTML = '<div style="text-align: center; color: var(--text-muted); margin-top: 2rem; font-size: 0.85rem;">No items yet</div>';
                document.getElementById('label-total').innerText = '₱0.00';
                return;
            }
            let total = 0;
            container.innerHTML = cart.map((item, i) => {
                const sub = item.price * item.quantity;
                total += sub;
                return `<div class="order-row">
                    <div>
                        <div style="font-weight:700; font-size:0.85rem;">${item.name}</div>
                        <div style="font-size:0.72rem; color:var(--text-muted);">₱${item.price.toFixed(2)} each</div>
                    </div>
                    <div style="display:flex; align-items:center; gap:8px;">
                        <div class="order-qty-controls">
                            <button class="qty-btn" onclick="changeQty(${i}, -1)">−</button>
                            <span style="font-weight:800; font-size:0.85rem; min-width:18px; text-align:center;">${item.quantity}</span>
                            <button class="qty-btn" onclick="changeQty(${i}, 1)">+</button>
                        </div>
                        <span style="font-weight:700; min-width:55px; text-align:right;">₱${sub.toFixed(2)}</span>
                        <span style="color:#c0392b; cursor:pointer; font-weight:800; font-size:1rem;" onclick="removeItem(${i})">×</span>
                    </div>
                </div>`;
            }).join('');
            document.getElementById('label-total').innerText = '₱' + total.toFixed(2);
        }

        function changeQty(i, delta) {
            cart[i].quantity += delta;
            if (cart[i].quantity <= 0) cart.splice(i, 1);
            renderCart();
        }

        function removeItem(i) { cart.splice(i, 1); renderCart(); }
        function clearCart() { cart = []; renderCart(); }

        function submitOrder() {
            if(cart.length === 0) { alert('No order recorded.'); return; }

            const btn = document.getElementById('btn-submit');
            btn.disabled = true; btn.innerText = 'PROCESSING...';

            fetch('/cashier', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({
                    items: cart,
                    payment_method: paymentMethod
                })
            }).then(r => {
                if(!r.ok) throw new Error('Server Error');
                return r.json();
            }).then(d => {
                if(d.success) {
                    showReceipt(d.receipt);
                    clearCart();
                } else {
                    alert('Failed: ' + (d.message || 'Unknown error'));
                }
            }).catch(err => {
                console.error(err);
                alert('An error occurred.');
            }).finally(() => { btn.disabled = false; btn.innerText = 'COMPLETE ORDER'; });
        }

        function showReceipt(receipt) {
            document.getElementById('receipt-date').innerText = receipt.date;
            document.getElementById('receipt-order-id').innerText = receipt.order_id;
            document.getElementById('receipt-cashier').innerText = receipt.cashier;
            document.getElementById('receipt-total-amount').innerText = '₱' + parseFloat(receipt.total).toFixed(2);
            document.getElementById('receipt-method').innerText = receipt.payment_method;

            let itemsHtml = '';
            receipt.items.forEach(item => {
                itemsHtml += `<div class="receipt-item">
                    <span>${item.qty}x ${item.name}</span>
                    <span>₱${parseFloat(item.subtotal).toFixed(2)}</span>
                </div>`;
            });
            document.getElementById('receipt-items').innerHTML = itemsHtml;
            document.getElementById('receipt-modal').style.display = 'flex';
        }

        function closeReceipt() { document.getElementById('receipt-modal').style.display = 'none'; }

        function printReceipt() {
            const content = document.getElementById('receipt-content').innerHTML;
            const win = window.open('', '_blank', 'width=400,height=600');
            win.document.write(`<html><head><title>Receipt</title>
                <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Playfair+Display:wght@900&display=swap" rel="stylesheet">
                <style>
                    body { font-family: 'Inter', sans-serif; padding: 1rem; font-size: 13px; color: #2D1B0E; }
                    h3 { font-family: 'Playfair Display', serif; }
                    .receipt-header { text-align: center; margin-bottom: 1rem; padding-bottom: 0.75rem; border-bottom: 2px dashed #ccc; }
                    .receipt-item { display: flex; justify-content: space-between; padding: 3px 0; }
                    .receipt-divider { border-top: 1px dashed #ccc; margin: 0.5rem 0; }
                    .receipt-total { display: flex; justify-content: space-between; font-weight: 800; font-size: 1.1em; margin: 0.5rem 0; }
                    .cash-row { display: flex; justify-content: space-between; margin-bottom: 0.25rem; font-size: 0.9em; }
                    .receipt-meta { font-size: 0.8em; text-align: center; margin-top: 0.75rem; padding-top: 0.5rem; border-top: 2px dashed #ccc; color: #8B7355; }
                </style></head><body>${content}</body></html>`);
            win.document.close();
            setTimeout(() => { win.print(); win.close(); }, 500);
        }
    </script>
</x-app-layout>
