<x-app-layout>
    @section('header_title', 'My Order History')

    <style>
        .orders-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 2rem 0;
        }

        .order-card {
            background: #ffffff;
            border: 1px solid rgba(123, 91, 42, 0.1);
            border-radius: 28px;
            margin-bottom: 2rem;
            overflow: hidden;
            box-shadow: 0 12px 35px -8px rgba(74, 53, 32, 0.08);
            transition: transform 0.3s;
        }

        .order-card:hover {
            transform: translateY(-4px);
            border-color: rgba(123, 91, 42, 0.25);
        }

        .order-header {
            padding: 1.5rem 2rem;
            background: #FAF5ED;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(123, 91, 42, 0.08);
        }

        .order-id {
            font-weight: 900;
            color: #2D1B0E;
            font-size: 1.1rem;
        }

        .order-date {
            font-size: 0.85rem;
            color: #8B7355;
            font-weight: 600;
        }

        .status-badge {
            padding: 6px 14px;
            border-radius: 10px;
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .st-pending { background: rgba(200, 155, 78, 0.15); color: #7B5B2A; }
        .st-paid { background: rgba(34, 150, 94, 0.12); color: #2d8a4e; }

        .order-body {
            padding: 2rem;
        }

        .item-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            font-size: 0.95rem;
        }

        .item-name {
            font-weight: 700;
            color: #2D1B0E;
        }

        .item-qty {
            color: #8B7355;
            font-weight: 600;
            margin-left: 8px;
        }

        .item-price {
            font-weight: 800;
            color: #7B5B2A;
        }

        .order-footer {
            padding: 1.5rem 2rem;
            border-top: 1px dashed rgba(123, 91, 42, 0.15);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .total-label {
            font-size: 0.8rem;
            text-transform: uppercase;
            font-weight: 800;
            color: #8B7355;
        }

        .total-amount {
            font-size: 1.5rem;
            font-weight: 900;
            color: #7B5B2A;
        }

        .empty-state {
            text-align: center;
            padding: 6rem 2rem;
            background: #ffffff;
            border-radius: 32px;
            border: 2px dashed rgba(123, 91, 42, 0.15);
        }
    </style>

    <div class="orders-container">
        @forelse($orders as $order)
            <div class="order-card">
                <div class="order-header">
                    <div>
                        <div class="order-id">Order #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</div>
                        <div class="order-date">{{ $order->created_at->format('M d, Y — g:i A') }}</div>
                    </div>
                    <span class="status-badge st-{{ strtolower($order->status) }}">
                        {{ $order->status }}
                    </span>
                </div>
                
                <div class="order-body">
                    @foreach($order->items as $item)
                        <div class="item-row">
                            <div>
                                <span class="item-name">{{ $item->product->name ?? 'Unknown Item' }}</span>
                                <span class="item-qty">× {{ $item->quantity }}</span>
                            </div>
                            <span class="item-price">₱{{ number_format($item->subtotal, 2) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="order-footer">
                    <span class="total-label">Total Amount</span>
                    <span class="total-amount">₱{{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <div style="font-size: 4rem; margin-bottom: 2rem; opacity: 0.2;">🛒</div>
                <h2 style="font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 900; color: #2D1B0E; margin-bottom: 1rem;">No Orders Found</h2>
                <p style="color: #8B7355; margin-bottom: 2.5rem;">You haven't placed any orders yet. Start browsing our menu to enjoy some delicious food!</p>
                <a href="{{ route('customer.menu') }}" style="text-decoration: none; padding: 1rem 2.5rem; background: #7B5B2A; color: white; border-radius: 12px; font-weight: 800;">Browse Menu</a>
            </div>
        @endforelse
    </div>
</x-app-layout>
