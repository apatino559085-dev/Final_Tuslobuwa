<x-app-layout>
    @section('header_title', 'Sales Analytics')

    <style>
        :root {
            --accent: #5C3A21;
            --accent-soft: #8D6E63;
            --accent-glass: rgba(92, 58, 33, 0.05);
            --bg-body: #FAF7F2;
            --bg-card: #FFFFFF;
            --text-main: #2D1B0E;
            --text-muted: #8B7355;
            --border: rgba(92, 58, 33, 0.1);
            --shadow-premium: 0 20px 50px -12px rgba(92, 58, 33, 0.12);
        }

        .analytics-wrapper { padding-bottom: 5rem; }

        /* KPI Dashboard */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .kpi-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 32px;
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-premium);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .kpi-card:hover { transform: translateY(-8px); border-color: var(--accent); }

        .kpi-icon {
            position: absolute; right: -10px; bottom: -10px;
            font-size: 5rem; color: var(--accent); opacity: 0.04;
            transform: rotate(-15deg);
        }

        .kpi-label { font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.15em; color: var(--text-muted); margin-bottom: 1rem; }
        .kpi-value { font-size: 2.5rem; font-weight: 900; color: var(--text-main); letter-spacing: -0.03em; }
        .kpi-meta { font-size: 0.85rem; font-weight: 700; color: var(--accent-soft); display: flex; align-items: center; gap: 8px; margin-top: 0.5rem; }

        /* Insights Grid */
        .insights-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2.5rem;
            margin-bottom: 3rem;
        }

        .insight-panel {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 40px;
            padding: 2.5rem;
            box-shadow: var(--shadow-premium);
        }

        .insight-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2.5rem; }
        .insight-title { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 900; color: var(--text-main); }

        /* Distribution Rows */
        .dist-row {
            display: flex; align-items: center; justify-content: space-between;
            padding: 1.25rem 0;
            border-bottom: 1px solid var(--border);
        }
        .dist-row:last-child { border-bottom: none; }

        .dist-info { display: flex; align-items: center; gap: 1.25rem; }
        .dist-icon {
            width: 44px; height: 44px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; background: var(--bg-body); border: 1px solid var(--border);
        }
        .dist-name { font-weight: 800; font-size: 1rem; color: var(--text-main); }
        .dist-count { font-size: 0.75rem; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.1em; }
        .dist-value { font-weight: 900; font-size: 1.15rem; color: var(--accent); }

        /* Ledger Table */
        .ledger-panel {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 40px;
            padding: 3rem;
            box-shadow: var(--shadow-premium);
        }

        .ledger-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 3.5rem; flex-wrap: wrap; gap: 2rem; }
        .ledger-title { font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 900; color: var(--text-main); }

        .ledger-filters { display: flex; gap: 1.5rem; align-items: center; flex-wrap: wrap; }
        
        .period-selector {
            display: flex; background: var(--bg-body); padding: 5px;
            border-radius: 18px; border: 1.5px solid var(--border);
        }
        .period-link {
            padding: 0.75rem 1.5rem; border-radius: 14px; text-decoration: none;
            color: var(--text-muted); font-weight: 800; font-size: 0.8rem;
            transition: 0.3s;
        }
        .period-link:hover { color: var(--accent); }
        .period-link.active { background: white; color: var(--accent); box-shadow: 0 4px 12px rgba(0,0,0,0.05); }

        .date-picker { display: flex; gap: 0.75rem; align-items: center; }
        .input-elite {
            background: var(--bg-body); border: 1.5px solid var(--border);
            border-radius: 14px; padding: 0.8rem 1.2rem; color: var(--text-main);
            font-size: 0.9rem; outline: none; font-family: inherit; font-weight: 700;
            transition: 0.3s;
        }
        .input-elite:focus { border-color: var(--accent); background: white; }

        .btn-filter {
            background: var(--accent); color: white; padding: 0.85rem 2rem; border-radius: 14px;
            border: none; font-weight: 900; font-size: 0.9rem; text-transform: uppercase;
            letter-spacing: 0.1em; cursor: pointer; transition: 0.3s;
        }
        .btn-filter:hover { transform: translateY(-3px); filter: brightness(1.1); box-shadow: 0 10px 20px var(--accent-glass); }

        .btn-action {
            display: inline-flex; align-items: center; gap: 10px;
            background: white; border: 2px solid var(--border);
            color: var(--text-main); padding: 0.85rem 1.75rem; border-radius: 14px;
            font-weight: 800; font-size: 0.85rem; text-decoration: none; transition: 0.3s;
        }
        .btn-action:hover { border-color: var(--accent); color: var(--accent); }

        /* Modern Data Table */
        .data-table { width: 100%; border-collapse: separate; border-spacing: 0 12px; }
        .data-table th { padding: 1.25rem 1.5rem; text-align: left; font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.2em; font-weight: 800; }
        .data-table td { padding: 2rem 1.5rem; background: var(--bg-body); border-top: 1.5px solid var(--border); border-bottom: 1.5px solid var(--border); }
        .data-table tr td:first-child { border-left: 1.5px solid var(--border); border-radius: 24px 0 0 24px; }
        .data-table tr td:last-child { border-right: 1.5px solid var(--border); border-radius: 0 24px 24px 0; }
        
        .ref-id { font-family: 'Playfair Display', serif; font-weight: 900; color: var(--accent); font-size: 1.25rem; }
        .time-label { color: var(--text-muted); font-size: 0.85rem; font-weight: 700; }
        .amount-label { font-size: 1.4rem; font-weight: 900; color: var(--text-main); }

        .pill {
            display: inline-flex; align-items: center; gap: 8px; padding: 6px 14px; border-radius: 10px;
            font-size: 0.7rem; font-weight: 900; text-transform: uppercase; letter-spacing: 0.05em;
        }
        .pill-cash { background: #E8F5E9; color: #2E7D32; }
        .pill-gcash { background: #E3F2FD; color: #1565C0; }
        .pill-maya { background: #F1F8E9; color: #33691E; }

        .item-stack { display: flex; flex-direction: column; gap: 6px; }
        .item-pill { display: flex; align-items: center; gap: 8px; font-size: 0.9rem; font-weight: 700; color: var(--text-main); }
        .item-qty { background: var(--accent-glass); color: var(--accent); padding: 2px 8px; border-radius: 6px; font-size: 0.7rem; font-weight: 900; }

        /* Pagination Premium Styling */
        .pagination-area { margin-top: 4rem; display: flex; justify-content: center; width: 100%; }
        .pagination-area nav { display: flex; list-style: none; gap: 8px; align-items: center; }
        .pagination-area .pagination { display: flex; gap: 8px; list-style: none; padding: 0; margin: 0; }
        .pagination-area .page-item { display: inline-block; }
        .pagination-area .page-link, .pagination-area .page-item span, .pagination-area .page-item a {
            display: flex; align-items: center; justify-content: center;
            min-width: 44px; height: 44px; padding: 0 16px;
            background: white; border: 1.5px solid var(--border);
            border-radius: 14px; color: var(--text-muted);
            font-weight: 800; font-size: 0.85rem; text-decoration: none;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .pagination-area .page-item.active span, .pagination-area .page-item.active a {
            background: var(--accent); color: white; border-color: var(--accent);
            box-shadow: 0 8px 20px var(--accent-glass);
        }
        .pagination-area .page-item:not(.active):not(.disabled) a:hover {
            border-color: var(--accent); color: var(--accent); transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        }
        .pagination-area .page-item.disabled span { opacity: 0.4; cursor: not-allowed; }
        .pagination-area .hidden { display: none; }
        .pagination-area svg { width: 20px; height: 20px; }

        @media (max-width: 1100px) {
            .kpi-grid, .insights-grid { grid-template-columns: 1fr; }
            .ledger-header { flex-direction: column; align-items: flex-start; }
        }
    </style>

    <div class="analytics-wrapper">
        {{-- KPI SECTION --}}
        <div class="kpi-grid">
            <div class="kpi-card">
                <i data-lucide="gem" class="kpi-icon"></i>
                <div class="kpi-label">Total Net Revenue</div>
                <div class="kpi-value">₱{{ number_format($totalSales, 2) }}</div>
                <div class="kpi-meta"><i data-lucide="check-circle" style="width:16px"></i> {{ $totalOrders }} Verified Orders</div>
            </div>
            <div class="kpi-card">
                <i data-lucide="shopping-cart" class="kpi-icon"></i>
                <div class="kpi-label">Order Volume</div>
                <div class="kpi-value">{{ $totalOrders }}</div>
                <div class="kpi-meta"><i data-lucide="activity" style="width:16px"></i> Total across selection</div>
            </div>
            <div class="kpi-card">
                <i data-lucide="trending-up" class="kpi-icon"></i>
                <div class="kpi-label">Average Ticket</div>
                <div class="kpi-value">₱{{ number_format($avgOrderValue, 2) }}</div>
                <div class="kpi-meta"><i data-lucide="zap" style="width:16px"></i> Performance mean</div>
            </div>
        </div>

        {{-- TREND CHART SECTION --}}
        <div class="insight-panel" style="margin-bottom: 3rem;">
            <div class="insight-header">
                <h3 class="insight-title">Revenue Trends</h3>
                <div style="font-size: 0.8rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase;">
                    Performance Over Selected Period
                </div>
            </div>
            <div style="height: 300px; position: relative;">
                <canvas id="trendChart"></canvas>
            </div>
        </div>

        {{-- INSIGHTS SECTION --}}
        <div class="insights-grid">
            <div class="insight-panel">
                <div class="insight-header">
                    <h3 class="insight-title">Payment Distribution</h3>
                    <i data-lucide="credit-card" style="color: var(--accent-soft)"></i>
                </div>
                <div class="dist-list">
                    @forelse($paymentBreakdown as $method => $data)
                        @php $mc = strtolower($method); @endphp
                        <div class="dist-row">
                            <div class="dist-info">
                                <div class="dist-icon">
                                    @if($mc === 'cash')
                                        <img src="https://www.bing.com/th/id/OIP.CbsewaWg1HV32BFwpWO8cgHaF7?w=193&h=154&c=8&rs=1&qlt=90&o=6&dpr=1.2&pid=3.1&rm=2" style="width: 24px; height: 24px; object-fit: contain;">
                                    @elseif($mc === 'gcash')
                                        <img src="https://tse1.mm.bing.net/th/id/OIP.MJWGcNqXwA4r4nOkF0cuFAHaGL?rs=1&pid=ImgDetMain&o=7&rm=3" style="width: 24px; height: 24px; object-fit: contain;">
                                    @else
                                        <img src="https://cdn.manilastandard.net/wp-content/uploads/2025/02/maya-logo-black.png" style="width: 30px; height: 30px; object-fit: contain;">
                                    @endif
                                </div>
                                <div>
                                    <div class="dist-name">{{ strtoupper($method) }}</div>
                                    <div class="dist-count">{{ $data['count'] }} transactions</div>
                                </div>
                            </div>
                            <div class="dist-value">₱{{ number_format($data['total'], 2) }}</div>
                        </div>
                    @empty
                        <div style="text-align: center; padding: 4rem; opacity: 0.3;">No data available.</div>
                    @endforelse
                </div>
            </div>

            <div class="insight-panel">
                <div class="insight-header">
                    <h3 class="insight-title">Top Performing Products</h3>
                    <i data-lucide="star" style="color: var(--accent-soft)"></i>
                </div>
                <div class="dist-list">
                    @forelse($topItems as $item)
                        <div class="dist-row">
                            <div class="dist-info">

                                <div>
                                    <div class="dist-name">{{ $item->product->name ?? 'Premium Item' }}</div>
                                    <div class="dist-count">{{ $item->total_qty }} units sold</div>
                                </div>
                            </div>
                            <div class="dist-value">₱{{ number_format($item->total_sales, 2) }}</div>
                        </div>
                    @empty
                        <div style="text-align: center; padding: 4rem; opacity: 0.3;">No sales data.</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- LEDGER SECTION --}}
        <div class="ledger-panel">
            <div class="ledger-header">
                <h2 class="ledger-title">Transaction Ledger</h2>
                <div class="ledger-filters">
                    <div class="period-selector">
                        <a href="?period=today" class="period-link {{ request('period') === 'today' ? 'active' : '' }}">Today</a>
                        <a href="?period=week" class="period-link {{ request('period') === 'week' ? 'active' : '' }}">This Week</a>
                        <a href="?period=month" class="period-link {{ request('period') === 'month' ? 'active' : '' }}">This Month</a>
                    </div>
                    <form method="GET" class="date-picker">
                        <input type="date" name="from" class="input-elite" value="{{ request('from', date('Y-m-d')) }}">
                        <span style="font-weight: 900; color: var(--text-muted); opacity: 0.3;">-</span>
                        <input type="date" name="to" class="input-elite" value="{{ request('to', date('Y-m-d')) }}">
                        <button type="submit" class="btn-filter">Filter</button>
                    </form>
                    <a href="{{ route('sales.export', request()->all()) }}" class="btn-action">
                        <i data-lucide="file-down" style="width:18px"></i> Export CSV
                    </a>
                </div>
            </div>

            <table class="data-table">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Timestamp</th>
                        <th>Composition</th>
                        <th>Net Total</th>
                        <th>Channel</th>
                        <th>Personnel</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><span class="ref-id">#{{ str_pad($order->order_id, 5, '0', STR_PAD_LEFT) }}</span></td>
                            <td>
                                <div class="time-label">{{ \Carbon\Carbon::parse($order->order_date)->format('M d, Y') }}</div>
                                <div class="time-label" style="opacity: 0.5; font-size: 0.75rem;">{{ \Carbon\Carbon::parse($order->order_date)->format('h:i A') }}</div>
                            </td>
                            <td>
                                <div class="item-stack">
                                    @foreach($order->items as $item)
                                        <div class="item-pill">
                                            <span class="item-qty">{{ $item->quantity }}</span>
                                            <span>{{ $item->product->name ?? 'Item' }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </td>
                            <td><div class="amount-label">₱{{ number_format($order->total_amount, 2) }}</div></td>
                            <td>
                                @php $mc = strtolower($order->payment_method); @endphp
                                <span class="pill pill-{{ in_array($mc, ['gcash', 'maya', 'cash']) ? $mc : 'cash' }}">
                                    @if($mc === 'cash') <img src="https://www.bing.com/th/id/OIP.CbsewaWg1HV32BFwpWO8cgHaF7?w=193&h=154&c=8&rs=1&qlt=90&o=6&dpr=1.2&pid=3.1&rm=2" style="width: 18px; height: 18px; object-fit: contain; margin-right: 5px;"> @elseif($mc === 'gcash') <img src="https://tse1.mm.bing.net/th/id/OIP.MJWGcNqXwA4r4nOkF0cuFAHaGL?rs=1&pid=ImgDetMain&o=7&rm=3" style="width: 18px; height: 18px; object-fit: contain; margin-right: 5px;"> @else <img src="https://cdn.manilastandard.net/wp-content/uploads/2025/02/maya-logo-black.png" style="width: 20px; height: 20px; object-fit: contain; margin-right: 5px;"> @endif {{ strtoupper($order->payment_method) }}
                                </span>
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width:36px; height:36px; border-radius:12px; background:var(--accent-glass); color:var(--accent); display:flex; align-items:center; justify-content:center; font-weight:900; font-size:0.8rem; border: 1px solid var(--border);">
                                        {{ strtoupper(substr($order->user->name ?? 'S', 0, 1)) }}
                                    </div>
                                    <span style="font-weight: 800; font-size: 0.95rem; color: var(--text-main);">{{ $order->user->name ?? 'System' }}</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 6rem; opacity: 0.3;">
                                <i data-lucide="database" style="width: 48px; height: 48px; margin-bottom: 1.5rem;"></i>
                                <p style="font-weight: 800;">No transactions recorded for this selection.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="pagination-area">
                {{ $orders->links() }}
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        lucide.createIcons();

        // Initialize Trend Chart
        const ctx = document.getElementById('trendChart').getContext('2d');
        const trendData = @json($salesTrend);
        
        const labels = trendData.map(d => {
            const date = new Date(d.date);
            return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
        });
        const values = trendData.map(d => d.total);

        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(92, 58, 33, 0.2)');
        gradient.addColorStop(1, 'rgba(92, 58, 33, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Daily Revenue',
                    data: values,
                    borderColor: '#5C3A21',
                    borderWidth: 4,
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#FFFFFF',
                    pointBorderColor: '#5C3A21',
                    pointBorderWidth: 2,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { intersect: false, mode: 'index' },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#FFFFFF',
                        titleColor: '#2D1B0E',
                        bodyColor: '#2D1B0E',
                        titleFont: { family: 'Outfit', size: 12, weight: '700' },
                        bodyFont: { family: 'Outfit', size: 14, weight: '800' },
                        padding: 12,
                        borderColor: 'rgba(92, 58, 33, 0.1)',
                        borderWidth: 1,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return ' ₱' + context.parsed.y.toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(92, 58, 33, 0.05)', drawBorder: false },
                        ticks: {
                            color: '#8B7355',
                            font: { family: 'Outfit', size: 11, weight: '700' },
                            callback: value => '₱' + value.toLocaleString()
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: {
                            color: '#8B7355',
                            font: { family: 'Outfit', size: 11, weight: '700' }
                        }
                    }
                }
            }
        });
    </script>
</x-app-layout>
