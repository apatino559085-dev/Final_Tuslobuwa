<x-app-layout>
    @section('header_title', 'Order Preparation Queue')

    <style>
        .queue-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
            padding-bottom: 2rem;
        }

        .order-card {
            background: white;
            border-radius: 20px;
            border: 1px solid rgba(123,91,42,0.08);
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transition: transform 0.2s;
        }
        .order-card:hover { transform: translateY(-3px); }

        .order-header {
            padding: 1.25rem;
            border-bottom: 1px solid rgba(123,91,42,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .order-id { font-weight: 900; font-size: 1.1rem; color: var(--text-main); }
        .order-time { font-size: 0.75rem; color: var(--text-muted); font-weight: 600; }

        .order-body { padding: 1.25rem; flex-grow: 1; }
        .table-badge {
            background: rgba(123,91,42,0.06);
            color: var(--accent);
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            margin-bottom: 1rem;
            display: inline-block;
        }

        .items-list { list-style: none; padding: 0; margin: 0; }
        .item-row {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px dashed rgba(0,0,0,0.05);
            font-size: 0.9rem;
        }
        .item-qty { font-weight: 800; color: var(--accent); margin-right: 8px; }
        .item-name { font-weight: 600; color: var(--text-main); }

        .order-footer { padding: 1rem; background: rgba(250,245,237,0.5); }
        
        .status-strip {
            height: 6px; width: 100%;
        }
        .status-pending { background: #95a5a6; }
        .status-preparing { background: #f1c40f; } /* Yellow */
        .status-ready { background: #3498db; }     /* Blue */
        .status-served { background: #2ecc71; }    /* Green */

        .status-text {
            font-size: 0.7rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.75rem;
            display: block;
            text-align: center;
        }
        .text-preparing { color: #d4ac0d; }
        .text-ready { color: #2980b9; }
        .text-served { color: #27ae60; }

        .action-btns { display: grid; grid-template-columns: 1fr; gap: 0.5rem; }
        .btn-status {
            border: none;
            padding: 0.65rem;
            border-radius: 10px;
            font-weight: 800;
            font-size: 0.75rem;
            cursor: pointer;
            transition: all 0.2s;
            text-transform: uppercase;
        }
        .btn-preparing { background: #f1c40f; color: #7d6608; }
        .btn-ready { background: #3498db; color: white; }
        .btn-served { background: #2ecc71; color: white; }
        .btn-status:hover { opacity: 0.9; transform: scale(1.02); }
    </style>

    <div class="queue-container">
        @forelse($orders as $order)
            <div class="order-card">
                <div class="status-strip status-{{ $order->status }}"></div>
                <div class="order-header">
                    <span class="order-id">Order #{{ $order->order_id }}</span>
                    <span class="order-time">{{ $order->created_at->diffForHumans() }}</span>
                </div>
                <div class="order-body">
                    <span class="table-badge">{{ $order->table_number ?? 'Walk-in' }}</span>
                    <ul class="items-list">
                        @foreach($order->items as $item)
                            <li class="item-row">
                                <span>
                                    <span class="item-qty">{{ $item->quantity }}x</span>
                                    <span class="item-name">{{ $item->product->name ?? 'Unknown Item' }}</span>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="order-footer">
                    <span class="status-text text-{{ $order->status }}">Status: {{ ucfirst($order->status) }}</span>
                    
                    <div class="action-btns">
                        @if($order->status === 'pending')
                            <form action="{{ route('staff.order.status', $order->order_id) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="preparing">
                                <button type="submit" class="btn-status btn-preparing" style="width: 100%;">Start Preparing</button>
                            </form>
                        @elseif($order->status === 'preparing')
                            <form action="{{ route('staff.order.status', $order->order_id) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="ready">
                                <button type="submit" class="btn-status btn-ready" style="width: 100%;">Mark as Ready</button>
                            </form>
                        @elseif($order->status === 'ready')
                            <form action="{{ route('staff.order.status', $order->order_id) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="served">
                                <button type="submit" class="btn-status btn-served" style="width: 100%;">Mark as Served</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div style="grid-column: 1/-1; text-align: center; padding: 5rem; color: var(--text-muted);">
                <i data-lucide="utensils" style="width: 48px; height: 48px; opacity: 0.2; margin-bottom: 1rem;"></i>
                <p style="font-weight: 700;">No active orders in the queue.</p>
            </div>
        @endforelse
    </div>

    <script>
        // Auto refresh every 30 seconds to show new orders
        setTimeout(function() {
            window.location.reload();
        }, 30000);
    </script>
</x-app-layout>
