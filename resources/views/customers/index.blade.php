<x-app-layout>
    @section('header_title', 'Customer Management')

    <style>
        .customers-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: #ffffff;
            padding: 1.5rem;
            border-radius: 24px;
            border: 1px solid rgba(123, 91, 42, 0.1);
            box-shadow: 0 4px 20px -5px rgba(0,0,0,0.05);
        }

        .stat-label {
            font-size: 0.85rem;
            font-weight: 700;
            color: #8B7355;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }

        .stat-value {
            font-size: 1.75rem;
            font-weight: 900;
            color: #2D1B0E;
        }

        .search-bar {
            background: #ffffff;
            padding: 1.5rem;
            border-radius: 24px;
            border: 1px solid rgba(123, 91, 42, 0.1);
            margin-bottom: 2rem;
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .search-input {
            flex: 1;
            border: 1.5px solid rgba(123, 91, 42, 0.1);
            border-radius: 14px;
            padding: 0.75rem 1.25rem;
            font-size: 0.95rem;
        }

        .search-input:focus {
            outline: none;
            border-color: #7B5B2A;
            box-shadow: 0 0 0 4px rgba(123, 91, 42, 0.05);
        }

        .btn-premium {
            background: #7B5B2A;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            font-weight: 800;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-premium:hover {
            background: #4A3520;
            transform: translateY(-2px);
        }

        .customer-table {
            width: 100%;
            background: #ffffff;
            border-radius: 24px;
            border: 1px solid rgba(123, 91, 42, 0.1);
            overflow: hidden;
            border-collapse: collapse;
        }

        .customer-table th {
            text-align: left;
            padding: 1.25rem 1.5rem;
            background: #FAF5ED;
            color: #8B7355;
            font-weight: 800;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .customer-table td {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(123, 91, 42, 0.05);
            font-size: 0.95rem;
            color: #2D1B0E;
        }

        .customer-code {
            font-family: 'Monaco', 'Consolas', monospace;
            background: #FAF5ED;
            color: #7B5B2A;
            padding: 4px 8px;
            border-radius: 6px;
            font-weight: 800;
            font-size: 0.85rem;
        }

        .loyalty-badge {
            background: rgba(34, 150, 94, 0.1);
            color: #2d8a4e;
            padding: 4px 10px;
            border-radius: 8px;
            font-weight: 800;
            font-size: 0.75rem;
        }

        .reward-eligible {
            background: rgba(200, 155, 78, 0.1);
            color: #7B5B2A;
            padding: 4px 10px;
            border-radius: 8px;
            font-weight: 800;
            font-size: 0.75rem;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
    </style>

    <div class="customers-container">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Customers</div>
                <div class="stat-value">{{ $stats['total'] }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Daily Visits</div>
                <div class="stat-value">{{ $stats['daily_visits'] }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Loyal Members</div>
                <div class="stat-value">{{ $stats['loyal_members'] }}</div>
            </div>
        </div>

        <div class="search-bar">
            <form action="{{ route('admin.customers.index') }}" method="GET" style="flex:1; display:flex; gap:1rem;">
                <input type="text" name="search" value="{{ $search }}" class="search-input" placeholder="Search by name, ID, or phone...">
                <button type="submit" class="btn-premium">Search</button>
            </form>
            <a href="{{ route('admin.customers.report') }}" class="btn-premium" style="background: #2D1B0E;">Daily Report</a>
        </div>

        <table class="customer-table">
            <thead>
                <tr>
                    <th>Customer ID</th>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Visits</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($customers as $customer)
                    <tr>
                        <td><span class="customer-code">{{ $customer->customer_code }}</span></td>
                        <td style="font-weight: 800;">{{ $customer->customer_name }}</td>
                        <td>{{ $customer->contact_number ?? 'N/A' }}</td>
                        <td style="font-weight: 700;">{{ $customer->visit_count ?? 0 }}</td>
                        <td>
                            @if(isset($customer->visit_count) && $customer->isEligibleForReward())
                                <span class="reward-eligible">⭐ Reward Ready</span>
                            @elseif(isset($customer->visit_count) && $customer->visit_count >= 5)
                                <span class="loyalty-badge">Loyal</span>
                            @else
                                <span style="color: #8B7355; font-size: 0.8rem;">Regular</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex; gap:10px;">
                                <a href="{{ route('admin.customers.show', $customer) }}" style="color: #7B5B2A; font-weight: 800; text-decoration: none; font-size: 0.85rem;">View</a>
                                <a href="{{ route('admin.customers.edit', $customer) }}" style="color: #8B7355; font-weight: 800; text-decoration: none; font-size: 0.85rem;">Edit</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 2rem;">
            {{ $customers->links() }}
        </div>
    </div>
</x-app-layout>
