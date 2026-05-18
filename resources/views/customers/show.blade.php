<x-app-layout>
    @section('header_title', 'Customer Profile: ' . $customer->customer_code)

    <style>
        .profile-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 2rem;
        }

        .profile-header {
            background: #ffffff;
            padding: 2.5rem;
            border-radius: 32px;
            border: 1px solid rgba(123, 91, 42, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px -10px rgba(0,0,0,0.05);
        }

        .profile-info h1 {
            font-size: 2rem;
            font-weight: 900;
            color: #2D1B0E;
            margin: 0;
        }

        .profile-info p {
            color: #8B7355;
            margin: 5px 0 0;
            font-weight: 600;
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-box {
            background: #FAF5ED;
            padding: 1.5rem;
            border-radius: 20px;
            text-align: center;
        }

        .stat-box .value {
            font-size: 1.5rem;
            font-weight: 900;
            color: #7B5B2A;
            display: block;
        }

        .stat-box .label {
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            color: #8B7355;
            letter-spacing: 1px;
            margin-top: 5px;
        }

        .history-card {
            background: #ffffff;
            border-radius: 28px;
            border: 1px solid rgba(123, 91, 42, 0.1);
            padding: 2rem;
        }

        .history-title {
            font-size: 1.25rem;
            font-weight: 800;
            color: #2D1B0E;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .order-row {
            padding: 1.25rem;
            border-bottom: 1px solid rgba(123, 91, 42, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .order-row:last-child { border-bottom: none; }

        .order-meta { font-weight: 700; color: #2D1B0E; }
        .order-date { font-size: 0.8rem; color: #8B7355; }
        .order-total { font-weight: 900; color: #7B5B2A; }
    </style>

    <div class="profile-container">
        <div class="profile-header">
            <div class="profile-info">
                <h1>{{ $customer->customer_name }}</h1>
                <p>📞 {{ $customer->contact_number ?? 'No contact info' }}</p>
                <p>✉️ {{ $customer->email ?? 'No email' }}</p>
            </div>
            <div style="text-align: right;">
                <span style="font-family: monospace; font-weight: 900; color: #7B5B2A; font-size: 1.25rem; background: #FAF5ED; padding: 10px 20px; border-radius: 12px;">
                    {{ $customer->customer_code }}
                </span>
            </div>
        </div>

        <div class="stats-row">
            <div class="stat-box">
                <span class="value">{{ $customer->visit_count }}</span>
                <span class="label">Total Visits</span>
            </div>
            <div class="stat-box">
                <span class="value">₱{{ number_format($customer->orders->sum('total_amount'), 2) }}</span>
                <span class="label">Total Spent</span>
            </div>
            <div class="stat-box">
                <span class="value">{{ $customer->isEligibleForReward() ? 'Eligible' : 'Progressing' }}</span>
                <span class="label">Reward Status</span>
            </div>
        </div>

        <div class="history-card">
            <div class="history-title">
                <span>📋</span> Recent Order History
            </div>
            
            @forelse($orders as $order)
                <div class="order-row">
                    <div>
                        <div class="order-meta">Order #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</div>
                        <div class="order-date">{{ $order->created_at->format('M d, Y') }}</div>
                    </div>
                    <div class="order-total">₱{{ number_format($order->total_amount, 2) }}</div>
                </div>
            @empty
                <div style="text-align: center; padding: 3rem; color: #8B7355;">
                    No orders found for this customer.
                </div>
            @endforelse

            <div style="margin-top: 1.5rem;">
                {{ $orders->links() }}
            </div>
        </div>

        <div style="margin-top: 2rem; display: flex; gap: 1rem;">
            <a href="{{ route('admin.customers.edit', $customer) }}" style="text-decoration: none; padding: 1rem 2rem; background: #FAF5ED; color: #7B5B2A; border-radius: 12px; font-weight: 800;">Edit Record</a>
            <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                @csrf
                @method('DELETE')
                <button type="submit" style="padding: 1rem 2rem; background: #fee2e2; color: #b91c1c; border-radius: 12px; font-weight: 800; border: none; cursor: pointer;">Delete Customer</button>
            </form>
        </div>
    </div>
</x-app-layout>
