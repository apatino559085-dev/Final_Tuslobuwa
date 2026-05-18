<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;

class CashierController extends Controller
{
    public function index() 
    {
        // Get all products as per ERD
        $allMenuItems = Product::orderBy('name')->get();

        // Get active orders (from customers or walk-ins that are not yet paid/cancelled)
        $activeOrders = Order::with('items.product', 'user')
            ->whereNotIn('status', ['paid', 'cancelled'])
            ->orderBy('created_at', 'desc')
            ->paginate(5);

        return view('cashier', compact('allMenuItems', 'activeOrders'));
    }

    public function store(Request $request) 
    {
        try {
            if (!$request->items || count($request->items) == 0) {
                return response()->json(['success' => false, 'message' => 'No order recorded.'], 400);
            }

            $paymentMethod = strtolower($request->payment_method ?? 'cash');
            if (!in_array($paymentMethod, ['cash', 'gcash', 'maya'])) {
                $paymentMethod = 'cash';
            }

            $order = Order::create([
                'user_id'        => auth()->id(),
                'payment_method' => $paymentMethod,
                'status'         => 'paid', // Walk-in orders are usually paid immediately
                'order_date'     => now(),
                'total_amount'   => 0,
            ]);
            
            $total = 0;
            $receiptItems = [];

            foreach ($request->items as $item) {
                $product = Product::find($item['product_id']);
                if (!$product) continue;

                $qty = $item['quantity'] ?? 1;
                $subtotal = $product->price * $qty;
                $total += $subtotal;

                OrderItem::create([
                    'order_id'     => $order->order_id,
                    'product_id'   => $product->product_id,
                    'quantity'     => $qty,
                    'subtotal'     => $subtotal,
                ]);

                $receiptItems[] = [
                    'name' => $product->name,
                    'qty' => $qty,
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ];

            }
            
            $order->update(['total_amount' => $total]);

            // Record payment as per ERD
            Payment::create([
                'order_id' => $order->order_id,
                'amount' => $total,
                'payment_method' => $paymentMethod,
                'payment_date' => now(),
            ]);

            return response()->json([
                'success' => true, 
                'order_id' => $order->order_id, 
                'total' => $total,
                'receipt' => [
                    'order_id' => $order->order_id,
                    'date' => now()->format('M d, Y — g:i A'),
                    'cashier' => auth()->user()->name,
                    'items' => $receiptItems,
                    'total' => $total,
                    'payment_method' => $paymentMethod,
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Order failure: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function receipt(Order $order)
    {
        $order->load('items.product', 'user');
        return response()->json([
            'order_id' => $order->order_id,
            'date' => $order->order_date,
            'cashier' => $order->user->name ?? 'Unknown',
            'items' => $order->items->map(fn($i) => [
                'name' => $i->product->name ?? 'Unknown',
                'qty' => $i->quantity,
                'price' => $i->product->price ?? 0,
                'subtotal' => $i->subtotal,
            ]),
            'total' => $order->total_amount,
            'payment_method' => $order->payment_method,
        ]);
    }

    public function markAsPaid(Request $request, Order $order)
    {
        $request->validate([
            'payment_method' => 'required|in:cash,gcash,maya'
        ]);

        $order->update([
            'status' => 'paid',
            'payment_method' => $request->payment_method,
            'user_id' => auth()->id() // The cashier who accepted the payment
        ]);

        // Record payment as per ERD
        Payment::create([
            'order_id' => $order->order_id,
            'amount' => $order->total_amount,
            'payment_method' => $request->payment_method,
            'payment_date' => now(),
        ]);

        return back()->with('success', 'Order #' . $order->order_id . ' marked as paid via ' . strtoupper($request->payment_method));
    }
}

