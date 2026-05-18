<x-app-layout>
    @section('header_title', 'Dashboard')

    <style>
        :root {
            --accent: #5C3A21;
            --accent-light: #8D6E63;
            --accent-glass: rgba(92, 58, 33, 0.05);
            --bg-body: #FAF7F2;
            --bg-card: #FFFFFF;
            --text-main: #2D1B0E;
            --text-muted: #8B7355;
            --border: rgba(92, 58, 33, 0.1);
            --shadow-premium: 0 20px 50px -12px rgba(92, 58, 33, 0.12);
        }

        .dashboard-wrapper { display: flex; flex-direction: column; gap: 2.5rem; }

        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 32px;
            padding: 2rem;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-premium);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .stat-card:hover { transform: translateY(-8px); border-color: var(--accent); }

        .stat-label { font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.15em; color: var(--text-muted); margin-bottom: 1rem; }
        .stat-value { font-size: 2.5rem; font-weight: 900; color: var(--text-main); letter-spacing: -0.03em; }

        /* GOAL PROGRESS BAR */
        .goal-panel { background: white; border-radius: 35px; padding: 2.5rem; border: 1px solid var(--border); box-shadow: var(--shadow-premium); }
        .progress-container { height: 16px; background: #F1F5F9; border-radius: 50px; overflow: hidden; margin: 1.5rem 0; position: relative; }
        .progress-bar { height: 100%; background: linear-gradient(90deg, var(--accent), #10B981); border-radius: 50px; transition: width 1.5s cubic-bezier(0.34, 1.56, 0.64, 1); }
        
        /* BEST SELLERS GRID */
        .best-sellers-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-top: 1.5rem; }
        .seller-card { background: var(--bg-body); padding: 1.5rem; border-radius: 24px; border: 1px solid var(--border); display: flex; flex-direction: column; align-items: center; text-align: center; position: relative; }
        .seller-rank { position: absolute; top: -12px; left: 50%; transform: translateX(-50%); width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 900; font-size: 0.8rem; border: 2px solid white; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .rank-1 { background: #FCD34D; color: #92400E; }
        .rank-2 { background: #E2E8F0; color: #475569; }
        .rank-3 { background: #F97316; color: #FFFFFF; }
        .seller-name { font-weight: 800; color: var(--text-main); margin-top: 1rem; }
        .seller-qty { font-size: 0.75rem; color: var(--text-muted); font-weight: 700; margin-top: 4px; }

        /* ANALYTICS SECTION */
        .analytics-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; }
        .analytic-panel { background: white; border-radius: 32px; padding: 2rem; border: 1px solid var(--border); box-shadow: var(--shadow-premium); }
        .panel-title { font-family: 'Playfair Display', serif; font-size: 1.25rem; font-weight: 900; color: var(--text-main); margin-bottom: 1.5rem; display: flex; align-items: center; gap: 10px; }

        .payment-row { display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid rgba(0,0,0,0.03); }
        .payment-label { display: flex; align-items: center; gap: 8px; font-weight: 700; font-size: 0.85rem; }
        .payment-value { font-weight: 900; color: var(--accent); }

        .rush-badge { background: #FEF3C7; color: #92400E; padding: 1rem; border-radius: 20px; text-align: center; font-weight: 900; font-size: 1.25rem; border: 1px dashed #F59E0B; margin-top: 1rem; }

        /* ACTIVITY */
        .activity-item { display: flex; align-items: center; gap: 1.25rem; padding: 1.25rem 0; border-bottom: 1px solid var(--border); }
        .activity-avatar { width: 44px; height: 44px; border-radius: 14px; background: var(--accent-glass); color: var(--accent); display: flex; align-items: center; justify-content: center; font-weight: 900; }
        .activity-title { font-weight: 800; font-size: 0.95rem; color: var(--text-main); }
        .activity-price { font-weight: 900; color: var(--accent); }

    </style>

    <div class="dashboard-wrapper">
        {{-- 1. DAILY GOAL --}}
        <div class="goal-panel">
            @php 
                $dailyGoal = 5000; 
                $percentage = min(100, ($todaySales / $dailyGoal) * 100);
            @endphp
            <div style="display: flex; justify-content: space-between; align-items: flex-end;">
                <div>
                    <h2 class="panel-title" style="margin-bottom: 0.5rem;"><i data-lucide="target"></i> Daily Sales Goal</h2>
                    <p style="color: var(--text-muted); font-weight: 600; font-size: 0.9rem;">Targeting ₱{{ number_format($dailyGoal, 0) }} for today</p>
                </div>
                <div style="text-align: right;">
                    <span style="font-size: 2.5rem; font-weight: 900; color: var(--accent);">₱{{ number_format($todaySales, 2) }}</span>
                    <span style="font-size: 1.2rem; font-weight: 800; color: var(--text-muted);">/ ₱{{ number_format($dailyGoal, 0) }}</span>
                </div>
            </div>
            
            <div class="progress-container">
                <div class="progress-bar" style="width: {{ $percentage }}%"></div>
            </div>
            
            <div style="display: flex; justify-content: space-between; font-weight: 800; font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase;">
                <span>0% Starting</span>
                <span style="color: {{ $percentage >= 100 ? '#10B981' : 'inherit' }}">{{ round($percentage) }}% {{ $percentage >= 100 ? 'Goal Reached! 🎉' : 'Progress' }}</span>
                <span>100% Goal</span>
            </div>
        </div>

        <div class="analytics-grid">
            {{-- 2. BEST SELLERS --}}
            <div class="analytic-panel" style="grid-column: span 2;">
                <h2 class="panel-title"><i data-lucide="award"></i> Top 3 Best Sellers</h2>
                <div class="best-sellers-grid">
                    @forelse($bestSellers as $index => $item)
                        <div class="seller-card">
                            <div class="seller-rank rank-{{ $index + 1 }}">{{ $index + 1 }}</div>
                            <div style="width: 80px; height: 80px; background: white; border-radius: 20px; display: flex; align-items: center; justify-content: center; overflow: hidden; border: 2px solid {{ $index == 0 ? '#FCD34D' : ($index == 1 ? '#E2E8F0' : '#F97316') }}; box-shadow: 0 8px 20px rgba(0,0,0,0.05);">
                                @if($item->product && $item->product->image_url)
                                    <img src="{{ $item->product->image_url }}" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <span style="font-size: 1.5rem;">{{ $index == 0 ? '🥇' : ($index == 1 ? '🥈' : '🥉') }}</span>
                                @endif
                            </div>
                            <div class="seller-name">{{ $item->product->name ?? 'Unknown Item' }}</div>
                            <div class="seller-qty">{{ $item->total_qty }} units sold</div>
                            <div style="margin-top: 10px; font-weight: 900; color: var(--accent); font-size: 1.1rem;">₱{{ number_format($item->total_revenue, 0) }}</div>
                        </div>
                    @empty
                        <p style="grid-column: span 3; text-align: center; padding: 2rem; color: var(--text-muted);">No sales data yet.</p>
                    @endforelse
                </div>
            </div>

            {{-- 3. RUSH HOURS --}}
            <div class="analytic-panel">
                <h2 class="panel-title"><i data-lucide="zap"></i> Rush Hour</h2>
                <p style="color: var(--text-muted); font-weight: 600; font-size: 0.85rem;">Most orders are placed around:</p>
                <div class="rush-badge">{{ $peakHour }}</div>
                <div style="margin-top: 2rem; border-top: 1px solid var(--border); padding-top: 1.5rem;">
                    <p style="font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; margin-bottom: 1rem;">Recent Activity</p>
                    <div class="activity-list">
                        @foreach($recentOrders->take(3) as $order)
                            <div class="activity-item" style="padding: 0.75rem 0;">
                                <div class="activity-avatar" style="width: 32px; height: 32px; font-size: 0.7rem;">#{{ $order->order_id }}</div>
                                <div style="flex: 1;">
                                    <div class="activity-title" style="font-size: 0.8rem;">₱{{ number_format($order->total_amount, 0) }}</div>
                                    <div style="font-size: 0.65rem; color: var(--text-muted);">{{ \Carbon\Carbon::parse($order->order_date)->diffForHumans() }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="analytics-grid">
            {{-- 4. PAYMENT METHOD ANALYTICS --}}
            <div class="analytic-panel">
                <h2 class="panel-title"><i data-lucide="pie-chart"></i> Payment Methods</h2>
                <div style="margin-top: 1rem;">
                    @php 
                        $methods = ['cash' => 'Cash', 'gcash' => 'GCash', 'maya' => 'Maya'];
                        $colors = ['cash' => '#5C3A21', 'gcash' => '#2563EB', 'maya' => '#059669'];
                        $totalAll = array_sum($paymentBreakdown->toArray()) ?: 1;
                    @endphp
                    @foreach($methods as $key => $label)
                        @php 
                            $val = $paymentBreakdown[$key] ?? 0; 
                            $perc = ($val / $totalAll) * 100;
                        @endphp
                        <div class="payment-row">
                            <div class="payment-label">
                                <div style="width: 12px; height: 12px; border-radius: 3px; background: {{ $colors[$key] }}"></div>
                                {{ $label }}
                            </div>
                            <div class="payment-value">₱{{ number_format($val, 0) }} ({{ round($perc) }}%)</div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- 5. MONTHLY SALES CHART --}}
            <div class="analytic-panel" style="grid-column: span 2;">
                <h2 class="panel-title"><i data-lucide="trending-up"></i> Sales Performance</h2>
                <div style="height: 200px; position: relative;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>

        <div class="analytics-grid">
            {{-- 6. STAFF SUMMARY --}}
            <div class="analytic-panel" style="grid-column: span 3;">
                <h2 class="panel-title"><i data-lucide="qr-code"></i> Digital Menu Access</h2>
                <div style="display: flex; gap: 2rem; align-items: center;">
                    <a href="{{ route('public.menu') }}" target="_blank" style="flex: 1; text-decoration: none; transition: 0.3s;">
                        <div style="background: var(--bg-body); padding: 1.5rem; border-radius: 24px; border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; gap: 2rem; border-style: dashed; border-width: 2px;">
                             <div style="width: 60px; height: 60px; background: white; border-radius: 16px; display: flex; align-items: center; justify-content: center; color: var(--accent); border: 1px solid var(--border); box-shadow: 0 8px 20px rgba(0,0,0,0.05);">
                                <i data-lucide="qr-code" style="width: 32px; height: 32px;"></i>
                             </div>
                             <div>
                                <div style="font-size: 0.8rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.1em;">Customer Facing Menu</div>
                                <div style="font-weight: 900; color: #10B981; font-size: 1.4rem; display: flex; align-items: center; gap: 8px;">
                                    ACTIVE & LIVE <i data-lucide="external-link" style="width: 18px;"></i>
                                </div>
                                <p style="font-size: 0.75rem; color: var(--text-muted); font-weight: 600; margin-top: 5px;">Click here to open the menu for customers</p>
                             </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        lucide.createIcons();

        // Initialize Sales Chart
        const ctx = document.getElementById('salesChart').getContext('2d');
        const chartData = @json($monthlySalesChart);
        
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const labels = chartData.map(d => months[d.month - 1]);
        const values = chartData.map(d => d.total);

        // Create a beautiful gradient
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(92, 58, 33, 0.25)');
        gradient.addColorStop(1, 'rgba(92, 58, 33, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Revenue',
                    data: values,
                    borderColor: '#5C3A21',
                    borderWidth: 4,
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.45, // Smooth curves
                    pointRadius: 5,
                    pointHoverRadius: 8,
                    pointBackgroundColor: '#FFFFFF',
                    pointBorderColor: '#5C3A21',
                    pointBorderWidth: 3,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#FFFFFF',
                        titleColor: '#2D1B0E',
                        bodyColor: '#2D1B0E',
                        bodyFont: { family: 'Outfit', size: 14, weight: '800' },
                        titleFont: { family: 'Outfit', size: 12, weight: '600' },
                        padding: 15,
                        borderColor: 'rgba(92, 58, 33, 0.1)',
                        borderWidth: 1,
                        displayColors: false,
                        boxShadow: '0 10px 30px rgba(0,0,0,0.1)',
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
                        grid: {
                            color: 'rgba(92, 58, 33, 0.04)',
                            drawBorder: false,
                        },
                        ticks: {
                            color: '#8B7355',
                            font: { family: 'Outfit', size: 11, weight: '700' },
                            callback: function(value) {
                                if (value >= 1000) return '₱' + (value/1000) + 'k';
                                return '₱' + value;
                            }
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
