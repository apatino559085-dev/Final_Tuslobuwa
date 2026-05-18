<x-app-layout>
    @section('header_title', 'Incoming Online Orders')

    <style>
        .orders-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: 1.5rem;
        }

        .order-card {
            background: rgba(255,255,255,0.92);
            border: 1px solid rgba(123,91,42,0.08);
            border-radius: 20px;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            box-shadow: 0 4px 16px rgba(74,53,32,0.04);
            transition: transform 0.2s;
        }
        .order-card:hover { transform: translateY(-2px); }

        .order-header-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 1px solid rgba(123,91,42,0.08);
            padding-bottom: 1rem;
        }

        .badge {
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        .badge-pending { background: rgba(234, 179, 8, 0.1); color: #b8860b; }
        .badge-preparing { background: rgba(59, 130, 246, 0.1); color: #2563eb; }
        .badge-ready { background: rgba(123, 91, 42, 0.1); color: #7B5B2A; }
        .badge-delivery { background: rgba(34, 150, 94, 0.1); color: #2d8a4e; }

        .items-list {
            background: rgba(123,91,42,0.04);
            border-radius: 14px;
            padding: 1.25rem;
            max-height: 150px;
            overflow-y: auto;
        }

        .item-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            color: var(--text-main);
        }

        .info-row {
            display: flex;
            gap: 0.5rem;
            font-size: 0.85rem;
            color: var(--text-muted);
            align-items: center;
        }

        .action-area {
            margin-top: auto;
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .btn-action {
            flex: 1;
            padding: 0.8rem;
            border-radius: 12px;
            font-weight: 800;
            cursor: pointer;
            border: none;
            text-align: center;
            font-size: 0.9rem;
            transition: all 0.2s;
        }

        .btn-accept { 
            background: var(--accent, #7B5B2A); color: white; 
            box-shadow: 0 4px 12px rgba(123,91,42,0.2);
        }
        .btn-accept:hover { background: #4A3520; transform: translateY(-1px); }

        .btn-dispatch { 
            background: #2563eb; color: white;
            box-shadow: 0 4px 12px rgba(37,99,235,0.2); 
        }
        .btn-dispatch:hover { background: #1d4ed8; }

        .rider-select {
            width: 100%;
            background: rgba(255,255,255,0.8);
            border: 1.5px solid rgba(123,91,42,0.12);
            padding: 0.75rem;
            border-radius: 10px;
            color: var(--text-main);
            font-family: inherit;
        }
    </style>

    <div class="orders-grid">
        @forelse($orders as $order)
            <div class="order-card">
                <div class="order-header-row">
                    <div>
                        <div style="font-weight: 800; font-size: 1.1rem; color: var(--text-main);">Order #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</div>
                        <div style="font-size: 0.85rem; color: var(--text-muted);">{{ \Carbon\Carbon::parse($order->order_date)->diffForHumans() }}</div>
                    </div>
                    @if($order->status == 'pending') <span class="badge badge-pending">Pending</span>
                    @elseif($order->status == 'preparing') <span class="badge badge-preparing">Preparing</span>
                    @elseif($order->status == 'ready_for_pickup') <span class="badge badge-ready">Ready for Pickup</span>
                    @elseif($order->status == 'out_for_delivery') <span class="badge badge-delivery">Out for Delivery</span>
                    @endif
                </div>

                <div class="items-list">
                    @foreach($order->items as $item)
                        <div class="item-row">
                            <span><strong>{{ $item->quantity }}x</strong> {{ $item->product->name ?? 'Item' }}</span>
                            <span>₱{{ number_format($item->subtotal, 2) }}</span>
                        </div>
                    @endforeach
                    <div style="border-top: 1px solid rgba(123,91,42,0.1); margin-top: 0.5rem; padding-top: 0.5rem; display: flex; justify-content: space-between; font-weight: 800; color: var(--accent, #7B5B2A);">
                        <span>Total Due</span>
                        <span>₱{{ number_format($order->total_amount, 2) }}</span>
                    </div>
                </div>

                <div>
                    <div class="info-row">👤 <strong style="color:var(--text-main);">{{ $order->customer_name ?? 'Guest' }}</strong></div>
                    @if($order->customer_phone)
                        <div class="info-row">📱 {{ $order->customer_phone }}</div>
                    @endif
                </div>

                <div class="action-area">
                    @if(auth()->user()->role === 'staff')
                        <div style="width: 100%; padding: 0.8rem; border-radius: 12px; background: rgba(123,91,42,0.04); text-align: center; font-weight: 700; color: var(--text-muted); font-size: 0.85rem;">
                            View Only Mode
                        </div>
                    @else
                        @if($order->status === 'pending')
                            <form action="{{ route('cashier.online.accept', $order->id) }}" method="POST" style="width: 100%;">
                                @csrf
                                <button type="submit" class="btn-action btn-accept" style="width: 100%;">Accept & Start Cooking</button>
                            </form>
                        @elseif($order->status === 'preparing')
                            <form action="{{ route('cashier.online.dispatch', $order->id) }}" method="POST" style="width: 100%;">
                                @csrf
                                <button type="submit" class="btn-action btn-dispatch" style="width:100%;">Mark as Ready for Pickup</button>
                            </form>
                        @elseif($order->status === 'ready_for_pickup')
                            <form action="{{ route('cashier.online.complete', $order->id) }}" method="POST" style="width: 100%; background: rgba(45,150,94,0.05); padding: 1rem; border-radius: 14px; border: 1px solid rgba(45,150,94,0.1);">
                                @csrf
                                <div style="margin-bottom: 0.75rem;">
                                    <label style="font-size: 0.7rem; font-weight: 800; color: #2d8a4e; display: block; margin-bottom: 0.25rem;">CASH RECEIVED</label>
                                    <input type="number" step="0.01" name="cash_received" required 
                                           placeholder="0.00" 
                                           style="width: 100%; padding: 0.6rem; border-radius: 8px; border: 1.5px solid rgba(123,91,42,0.15); font-family: inherit; font-weight: 700;"
                                           oninput="let total = {{ $order->total_amount }}; let received = parseFloat(this.value) || 0; this.closest('form').querySelector('.change-val').innerText = '₱' + Math.max(0, received - total).toFixed(2); this.closest('form').querySelector('input[name=change_amount]').value = Math.max(0, received - total).toFixed(2);">
                                    <input type="hidden" name="change_amount" value="0">
                                    <div style="font-size: 0.75rem; margin-top: 0.4rem; color: var(--text-muted); display: flex; justify-content: space-between;">
                                        <span>CHANGE:</span>
                                        <span class="change-val" style="font-weight: 800; color: var(--text-main);">₱0.00</span>
                                    </div>
                                </div>
                                <button type="submit" class="btn-action btn-accept" style="width: 100%; background: #2d8a4e; padding: 0.6rem;">Complete & Pay</button>
                            </form>
                        @endif
                    @endif
                </div>
            </div>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 4rem; color: var(--text-muted); background: rgba(255,255,255,0.85); border-radius: 20px; border: 1px dashed rgba(123,91,42,0.15);">
                <div style="font-size: 3rem; margin-bottom: 1rem;">📭</div>
                <div style="font-weight: 800; font-size: 1.2rem; color: var(--text-main);">No new online orders right now.</div>
                <div style="font-size: 0.9rem; margin-top: 0.5rem;">Orders placed by customers will appear here automatically.</div>
            </div>
        @endforelse
    </div>
</x-app-layout>
