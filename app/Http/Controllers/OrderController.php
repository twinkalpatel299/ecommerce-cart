<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:15',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'pincode' => 'required|string|max:10',
            'cart_items' => 'required|array|min:1'
        ]);

        // Get current session cart
        $sessionId = $request->session()->getId();
        $cart = Cart::where('session_id', $sessionId)->first();

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json(['error' => 'Cart is empty'], 400);
        }

        // Calculate total
        $total = $cart->items->sum(function ($item) {
            return $item->quantity * $item->unit_price;
        });

        // Create order
        $order = Order::create([
            'order_number' => 'ORD-' . date('Ymd') . '-' . strtoupper(Str::random(6)),
            'session_id' => $sessionId,
            'customer_name' => $request->name,
            'customer_email' => $request->email,
            'customer_phone' => $request->phone,
            'shipping_address' => $request->address,
            'city' => $request->city,
            'pincode' => $request->pincode,
            'total' => $total,
            'status' => 'pending'
        ]);

        // Move cart items to order items
        foreach ($cart->items as $cartItem) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $cartItem->product_id,
                'quantity' => $cartItem->quantity,
                'unit_price' => $cartItem->unit_price,
                'subtotal' => $cartItem->quantity * $cartItem->unit_price
            ]);

            // Decrement product stock
            $cartItem->product->decrement('stock_quantity', $cartItem->quantity);
        }

        // Clear cart after successful order
        $cart->items()->delete();

        return response()->json([
            'message' => 'Order placed successfully!',
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'total' => $total
        ]);
    }
}
