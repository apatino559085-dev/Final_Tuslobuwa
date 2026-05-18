<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class StaffController extends Controller
{
    public function dashboard()
    {
        // Get non-cancelled orders, latest at top
        $orders = Order::with('items.product')
            ->where('status', '!=', 'cancelled')
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('staff.dashboard', compact('orders'));
    }

    public function updateStatus(Order $order, Request $request)
    {
        $request->validate([
            'status' => 'required|in:preparing,ready,served,cancelled'
        ]);

        $order->update(['status' => $request->status]);

        return back()->with('success', 'Order #' . $order->order_id . ' status updated to ' . $request->status);
    }
}
