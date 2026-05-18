<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;

class SalesController extends Controller
{
    public function index(Request $request) {
        $query = Order::with(['items.product', 'user'])->latest();

        // Filter by period preset
        $period = $request->period;
        if ($period === 'today') {
            $query->whereDate('order_date', today());
        } elseif ($period === 'week') {
            $query->whereBetween('order_date', [now()->startOfWeek(), now()->endOfWeek()]);
        } elseif ($period === 'month') {
            $query->whereMonth('order_date', now()->month)->whereYear('order_date', now()->year);
        } else {
            // Custom date range
            if ($request->from) $query->whereDate('order_date', '>=', $request->from);
            if ($request->to)   $query->whereDate('order_date', '<=', $request->to);
        }

        // Calculate summary stats on the full filtered query BEFORE paginating
        $summaryQuery = (clone $query);
        $allOrders = (clone $query)->get();
        
        $totalSales = $allOrders->sum('total_amount');
        $totalOrders = $allOrders->count();
        $avgOrderValue = $totalOrders > 0 ? $totalSales / $totalOrders : 0;

        // Payment method breakdown
        $paymentBreakdown = $allOrders->groupBy('payment_method')->map(fn($group) => [
            'count' => $group->count(),
            'total' => $group->sum('total_amount'),
        ]);

        // Top products for the period
        $orderIds = $allOrders->pluck('order_id');
        $topItems = OrderItem::selectRaw('product_id, sum(quantity) as total_qty, sum(subtotal) as total_sales')
            ->whereIn('order_id', $orderIds)
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        // Paginate the results for the list
        $orders = $query->paginate(5)->withQueryString();

        // Historical Sales Trend (for chart)
        $salesTrend = Order::selectRaw('DATE(order_date) as date, SUM(total_amount) as total')
            ->whereIn('order_id', $orderIds)
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('sales', compact(
            'orders', 'paymentBreakdown', 'topItems',
            'totalSales', 'totalOrders', 'avgOrderValue', 'salesTrend'
        ));
    }

    public function export(Request $request) {
        $query = Order::with(['items.product', 'user'])->latest();
        if ($request->from) $query->whereDate('order_date', '>=', $request->from);
        if ($request->to)   $query->whereDate('order_date', '<=', $request->to);
        $orders = $query->get();

        $filename = "sales_export_" . date('Y_m_d_H_i_s') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($orders) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Order #', 'Date', 'Product Name', 'Quantity', 'Subtotal', 'Order Total', 'Payment Method', 'Cashier']);

            foreach ($orders as $order) {
                foreach ($order->items as $item) {
                    fputcsv($file, [
                        $order->order_id,
                        \Carbon\Carbon::parse($order->order_date)->format('M d, Y g:i A'),
                        $item->product->name ?? 'Unknown item',
                        $item->quantity,
                        number_format($item->subtotal, 2),
                        number_format($order->total_amount, 2),
                        $order->payment_method,
                        $order->user->name ?? 'Unknown'
                    ]);
                }
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
