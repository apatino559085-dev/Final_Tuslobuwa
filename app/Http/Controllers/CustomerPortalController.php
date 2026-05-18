<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

class CustomerPortalController extends Controller
{
    public function menu()
    {
        $categories = Product::get()
            ->groupBy('type');
            
        return view('customer.menu', compact('categories'));
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'items' => 'required|array',
            ]);

            $total = 0;
            foreach ($request->items as $item) {
                $product = Product::find($item['id']);
                if ($product) {
                    $total += $product->price * ($item['qty'] ?? 1);
                }
            }

            // Since the ERD focuses on simple orders, we'll keep the customer logic simple or just use order fields
            $order = Order::create([
                'order_type' => 'online',
                'status' => 'pending',
                'order_date' => now(),
                'total_amount' => $total,
                'payment_method' => 'Cash',
                'customer_name' => auth()->user()->name,
                'user_id' => auth()->id(),
            ]);

            foreach ($request->items as $item) {
                $product = Product::find($item['id']);
                if ($product) {
                    $qty = $item['qty'] ?? 1;
                    OrderItem::create([
                        'order_id' => $order->order_id,
                        'product_id' => $product->product_id,
                        'quantity' => $qty,
                        'unit_price' => $product->price,
                        'subtotal' => $product->price * $qty,
                    ]);
                }
            }

            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function orders()
    {
        $orders = Order::with('items.product')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();
            
        return view('customer.orders', compact('orders'));
    }
}
