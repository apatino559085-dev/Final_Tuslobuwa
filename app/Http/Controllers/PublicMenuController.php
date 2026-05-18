<?php

namespace App\Http\Controllers;

use App\Models\Product;

class PublicMenuController extends Controller
{
    /**
     * Display the public customer-facing menu.
     * Accessible via QR code or direct link — no authentication required.
     */
    public function index()
    {
        // AUTO-FIX: If table is missing or empty, run migrations/seeding automatically
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('products')) {
                \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true, '--seed' => true]);
            } elseif (\App\Models\Product::count() === 0) {
                \Illuminate\Support\Facades\Artisan::call('db:seed', ['--force' => true]);
            }
        } catch (\Exception $e) {}

        $menuItems = Product::orderBy('type')
            ->orderBy('name')
            ->get()
            ->groupBy('type');

        $dishTypes = Product::dishTypes();

        return view('public.menu', compact('menuItems', 'dishTypes'));
    }

    /**
     * Process order placed by a customer from the public menu.
     */
    public function storeOrder(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'table_number' => 'nullable|integer',
            'cart_data' => 'required|string',
            'payment_method' => 'required|in:cash,gcash,maya'
        ]);

        $cart = json_decode($request->cart_data, true);
        
        if (empty($cart)) {
            return back()->withErrors(['cart' => 'Your order is empty.']);
        }

        $totalAmount = 0;
        $validCart = [];
        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            if ($product) {
                $qty = $item['qty'] ?? 1;
                $price = $product->price;
                $subtotal = $price * $qty;
                
                $validCart[$id] = [
                    'product' => $product,
                    'qty' => $qty,
                    'price' => $price,
                    'subtotal' => $subtotal
                ];
                $totalAmount += $subtotal;
            }
        }

        if (empty($validCart)) {
            return back()->withErrors(['cart' => 'Your cart contains outdated products. Please clear your cart and try again.']);
        }

        $order = \App\Models\Order::create([
            'order_date' => now(),
            'table_number' => $request->table_number ?? 0,
            'total_amount' => $totalAmount,
            'payment_method' => $request->payment_method, 
            'status' => 'pending', 
            'user_id' => null, 
        ]);

        $orderItems = [];
        foreach ($validCart as $id => $item) {
            $product = $item['product'];
            $qty = $item['qty'];
            $price = $item['price'];
            $subtotal = $item['subtotal'];

            $orderItems[] = [
                'name' => $product->name,
                'qty' => $qty,
                'price' => $price,
                'subtotal' => $subtotal
            ];

            \App\Models\OrderItem::create([
                'order_id' => $order->order_id,
                'product_id' => $id,
                'quantity' => $qty,
                'price' => $price,
                'subtotal' => $subtotal
            ]);
        }

        return redirect()->route('public.menu')->with([
            'success' => 'Order successfully sent!',
            'order_id' => str_pad($order->order_id, 5, '0', STR_PAD_LEFT),
            'order_total' => $totalAmount,
            'order_items' => $orderItems,
            'payment_method' => $request->payment_method
        ]);
    }
}
