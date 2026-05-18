<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Rider;

class RiderController extends Controller
{
    public function index()
    {
        $rider = Rider::where('user_id', auth()->id())->first();
        if (!$rider) {
            return response('Rider profile not found. Please contact admin.', 403);
        }

        // Your active and completed orders
        $myOrders = Order::with('items.product')
            ->where('rider_id', $rider->id)
            ->whereIn('status', ['out_for_delivery', 'delivered'])
            ->latest()
            ->get();

        // Orders waiting for ANY rider to pick up
        $availableOrders = Order::with('items.product')
            ->where('status', 'ready_for_pickup')
            ->whereNull('rider_id')
            ->latest()
            ->get();

        return view('rider.dashboard', compact('myOrders', 'availableOrders', 'rider'));
    }

    public function pickupOrder(Order $order)
    {
        $rider = Rider::where('user_id', auth()->id())->first();
        if (!$rider) return back()->with('error', 'Rider profile not found.');

        // Verify it's still available
        if ($order->status !== 'ready_for_pickup' || $order->rider_id !== null) {
            return back()->with('error', 'This order has already been picked up by someone else.');
        }

        $order->update([
            'status' => 'out_for_delivery',
            'rider_id' => $rider->id
        ]);

        $rider->update(['status' => 'busy']);

        return back()->with('success', 'Order picked up successfully! Drive safe.');
    }

    public function markDelivered(Order $order)
    {
        $order->update([
            'status' => 'delivered',
            'cash_received' => $order->total_amount,
            'change_amount' => 0
        ]);
        
        $rider = Rider::where('user_id', auth()->id())->first();
        if ($rider) {
            $pending = Order::where('rider_id', $rider->id)->where('status', 'out_for_delivery')->count();
            if ($pending == 0) {
                $rider->update(['status' => 'available']);
            }
        }

        return back()->with('success', 'Order marked as delivered!');
    }
}
