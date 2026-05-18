<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;

class DashboardController extends Controller
{
    public function index() {
        // Today's Sales
        $today = now()->toDateString();
        $todaySales = Order::whereDate('order_date', $today)->sum('total_amount');
        
        // Recent Orders
        $recentOrders = Order::with('user')
            ->latest('order_date')
            ->take(5)
            ->get();

        // 1. BEST SELLERS (Top 3)
        $bestSellers = OrderItem::selectRaw('product_id, SUM(quantity) as total_qty, SUM(subtotal) as total_revenue')
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->take(3)
            ->get();

        // 2. PAYMENT BREAKDOWN
        $paymentBreakdown = Order::selectRaw('payment_method, SUM(total_amount) as total')
            ->groupBy('payment_method')
            ->get()
            ->pluck('total', 'payment_method');

        // 3. PEAK HOURS
        $peakHourData = Order::selectRaw('HOUR(order_date) as hour, COUNT(*) as count')
            ->groupBy('hour')
            ->orderByDesc('count')
            ->first();
        
        $peakHour = $peakHourData ? date('g A', mktime($peakHourData->hour, 0, 0)) : 'N/A';

        // 4. MONTHLY CHART DATA
        $monthlySalesChart = Order::selectRaw('MONTH(order_date) as month, SUM(total_amount) as total')
            ->whereYear('order_date', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('dashboard', compact(
            'todaySales', 
            'recentOrders', 
            'bestSellers', 
            'paymentBreakdown', 
            'peakHour',
            'monthlySalesChart'
        ));
    }
}
