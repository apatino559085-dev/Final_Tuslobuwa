<x-app-layout>
    @section('header_title', 'Rider Dashboard')

    <style>
        .dashboard-wrapper {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 900;
            color: #2D1B0E;
            margin: 2rem 0 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .rider-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
            gap: 1.5rem;
        }

        .delivery-card {
            background: #ffffff;
            border: 1px solid rgba(123,91,42,0.1);
            border-radius: 24px;
            padding: 1.75rem;
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
            box-shadow: 0 4px 20px -5px rgba(74,53,32,0.06);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        .delivery-card:hover { 
            transform: translateY(-5px);
            box-shadow: 0 15px 35px -10px rgba(74,53,32,0.15);
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 10px;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .status-badge.available { background: rgba(123, 91, 42, 0.1); color: #7B5B2A; }
        .status-badge.delivery { background: rgba(59, 130, 246, 0.1); color: #2563eb; }
        .status-badge.done { background: rgba(34, 150, 94, 0.1); color: #2d8a4e; }

        .address-box {
            background: #FAF5ED;
            padding: 1.25rem;
            border-radius: 18px;
            font-size: 0.95rem;
            border-left: 5px solid #7B5B2A;
            color: #2D1B0E;
        }

        .item-summary {
            background: rgba(123,91,42,0.03);
            border: 1px solid rgba(123,91,42,0.06);
            border-radius: 18px;
            padding: 1.25rem;
        }

        .btn-action {
            width: 100%;
            padding: 1.1rem;
            border-radius: 16px;
            font-weight: 800;
            font-size: 1rem;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-pickup {
            background: #7B5B2A;
            color: white;
            box-shadow: 0 8px 20px -6px rgba(123,91,42,0.4);
        }
        .btn-pickup:hover { background: #4A3520; transform: translateY(-2px); }

        .btn-deliver {
            background: #22965e;
            color: white;
            box-shadow: 0 8px 20px -6px rgba(34,150,94,0.4);
        }
        .btn-deliver:hover { background: #1b7a4c; transform: translateY(-2px); }

        .empty-state {
            grid-column: 1 / -1;
            text-align: center;
            padding: 5rem 2rem;
            background: #ffffff;
            border-radius: 32px;
            border: 2px dashed rgba(123,91,42,0.1);
            color: #8B7355;
        }
    </style>

    <div class="dashboard-wrapper">
        
        <!-- SECTION 1: AVAILABLE FOR PICKUP -->
        <div class="section-title">
            <span>📦 Available for Pickup</span>
        </div>
        
        <div class="rider-grid">
            @forelse($availableOrders as $order)
                <div class="delivery-card">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <div style="font-weight:900; font-size:1.1rem; color: #2D1B0E;">Order #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</div>
                        <span class="status-badge available">Ready</span>
                    </div>

                    <div class="address-box">
                        <div style="margin-bottom:0.5rem; font-size: 0.8rem; color: #8B7355; text-transform: uppercase; font-weight: 700;">Delivery To</div>
                        <div style="font-weight: 800;">📍 {{ $order->delivery_address }}</div>
                    </div>

                    <div class="item-summary">
                        <div style="font-weight:800; color:#7B5B2A; margin-bottom:0.5rem; display: flex; justify-content: space-between;">
                            <span>COD Amount:</span>
                            <span>₱{{ number_format($order->total_amount, 2) }}</span>
                        </div>
                        <div style="font-size:0.85rem; color:#8B7355;">{{ $order->items->count() }} items in this order</div>
                    </div>

                    <form action="{{ route('rider.pickup', $order->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-action btn-pickup">
                            <span>Pick Up Order</span>
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19 7-7-7-7"></path><path d="M19 12H5"></path></svg>
                        </button>
                    </form>
                </div>
            @empty
                <div class="empty-state">
                    <div style="font-size: 3rem; margin-bottom:1rem; opacity: 0.2;">🥘</div>
                    <div style="font-weight: 800; font-size: 1.1rem;">No orders waiting to be picked up.</div>
                    <p style="font-size: 0.9rem; margin-top: 0.5rem;">Take a break! New orders will appear here as soon as they are ready.</p>
                </div>
            @endforelse
        </div>

        <!-- SECTION 2: MY DELIVERIES -->
        <div class="section-title" style="margin-top: 4rem;">
            <span>🏍️ My Active & Past Deliveries</span>
        </div>

        <div class="rider-grid">
            @forelse($myOrders as $order)
                <div class="delivery-card" style="{{ $order->status === 'delivered' ? 'opacity: 0.7;' : '' }}">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <div>
                            <div style="font-weight:900; font-size:1.1rem; color: #2D1B0E;">Order #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</div>
                            <div style="color:#8B7355; font-size:0.8rem; font-weight: 600;">{{ \Carbon\Carbon::parse($order->updated_at)->diffForHumans() }}</div>
                        </div>
                        @if($order->status === 'out_for_delivery') 
                            <span class="status-badge delivery">In Transit</span>
                        @else 
                            <span class="status-badge done">Delivered</span>
                        @endif
                    </div>

                    <div class="address-box" style="{{ $order->status === 'delivered' ? 'border-left-color: #A6A29A;' : '' }}">
                        <div style="margin-bottom:0.5rem;">👤 <strong>{{ $order->customer_name }}</strong></div>
                        <div style="margin-bottom:0.5rem;">📱 {{ $order->customer_phone }}</div>
                        <div>📍 {{ $order->delivery_address }}</div>
                    </div>

                    <div class="item-summary">
                        <div style="font-weight:800; color:#7B5B2A; margin-bottom:0.5rem;">COD: ₱{{ number_format($order->total_amount, 2) }}</div>
                        <ul style="margin:0; padding-left:1.2rem; color:#8B7355; font-size:0.85rem;">
                            @foreach($order->items as $item)
                            <li>{{ $item->quantity }}x {{ $item->product->name ?? 'Item' }}</li>
                            @endforeach
                        </ul>
                    </div>

                    @if($order->status === 'out_for_delivery')
                        <form action="{{ route('rider.deliver', $order->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-action btn-deliver">
                                <span>Mark as Delivered ✓</span>
                            </button>
                        </form>
                    @endif
                </div>
            @empty
                <div class="empty-state">
                    <div style="font-size: 3rem; margin-bottom:1rem; opacity: 0.2;">🛵</div>
                    <div style="font-weight: 800; font-size: 1.2rem;">You haven't picked up any orders yet.</div>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
