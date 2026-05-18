<x-app-layout>
    @section('header_title', 'Service Board')

    <style>
        .service-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
            gap: 2.5rem;
        }

        .order-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            gap: 2rem;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .order-card:hover {
            border-color: var(--accent);
            transform: translateY(-8px);
            box-shadow: 0 40px 80px -20px rgba(0,0,0,0.6);
        }

        .order-card::before {
            content: ""; position: absolute; top: 0; left: 0; width: 6px; height: 100%;
            background: var(--status-color, var(--accent));
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .order-id {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            font-weight: 900;
            color: var(--text-primary);
            line-height: 1;
        }

        .order-meta {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-secondary);
            margin-top: 0.5rem;
        }

        .status-pill {
            padding: 8px 16px;
            border-radius: 12px;
            font-size: 0.65rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
        }

        .items-container {
            background: rgba(255,255,255,0.02);
            border-radius: var(--radius-md);
            padding: 1.5rem;
            border: 1px solid rgba(255,255,255,0.03);
        }

        .item-line {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(255,255,255,0.03);
        }

        .item-line:last-child { border-bottom: none; }

        .item-qty {
            background: var(--accent);
            color: var(--bg-body);
            font-weight: 900;
            font-size: 0.75rem;
            padding: 2px 8px;
            border-radius: 6px;
            margin-right: 1rem;
        }

        .item-name {
            font-weight: 600;
            color: var(--text-primary);
            font-size: 1rem;
        }

        .customer-pill {
            display: flex;
            align-items: center;
            gap: 1rem;
            font-size: 0.85rem;
            color: var(--text-secondary);
            font-weight: 600;
        }

        .kds-footer {
            margin-top: auto;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Status Coloring */
        .status-pending { --status-color: #F59E0B; }
        .status-preparing { --status-color: #3B82F6; }
        .status-ready { --status-color: #10B981; }
        .status-completed { --status-color: #A8A29E; }
    </style>

    <div class="service-grid">
        @forelse($orders as $order)
            @php
                $statusClass = 'status-pending';
                if($order->status == 'preparing') $statusClass = 'status-preparing';
                elseif($order->status == 'ready_for_pickup') $statusClass = 'status-ready';
                elseif($order->status == 'completed' || $order->status == 'paid') $statusClass = 'status-completed';
            @endphp
            <div class="order-card {{ $statusClass }}">
                <div class="order-header">
                    <div>
                        <div class="order-id">#{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</div>
                        <div class="order-meta">
                            <span style="color: var(--accent);">TABLE {{ $order->table_number ?? 'W' }}</span>
                            &bull; {{ \Carbon\Carbon::parse($order->order_date)->diffForHumans() }}
                        </div>
                    </div>
                    <div class="status-pill">{{ strtoupper($order->status) }}</div>
                </div>

                <div class="items-container">
                    @foreach($order->items as $item)
                        <div class="item-line">
                            <span>
                                <span class="item-qty">{{ $item->quantity }}</span>
                                <span class="item-name">{{ $item->product->name ?? 'Dish' }}</span>
                            </span>
                        </div>
                    @endforeach
                </div>

                <div class="kds-footer">
                    <div class="customer-pill">
                        <i data-lucide="user" style="width: 16px;"></i>
                        {{ $order->customer_name ?? 'Guest' }}
                    </div>
                    @if($order->notes)
                        <div title="{{ $order->notes }}" style="color: var(--accent);"><i data-lucide="message-square" style="width: 18px;"></i></div>
                    @endif
                </div>
            </div>
        @empty
            <div style="grid-column: 1 / -1; text-align: center; padding: 10rem 2rem; opacity: 0.3;">
                <i data-lucide="inbox" style="width: 64px; height: 64px; margin-bottom: 2rem;"></i>
                <h2 style="font-family: 'Playfair Display', serif; font-size: 2rem;">No Active Orders</h2>
                <p>Everything is currently served.</p>
            </div>
        @endforelse
    </div>
</x-app-layout>
