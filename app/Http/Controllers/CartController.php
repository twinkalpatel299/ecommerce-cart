<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use App\Jobs\SendLowStockNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();
        $sessionId = $request->session()->getId();
        $cart = Cart::with(['items.product'])->where('session_id', $sessionId)->first();
        
        if (!$cart) {
            return response()->json(['items' => [], 'total' => 0]);
        }
        
        // ✅ Fresh stock from products table
        $cart->load(['items.product']);
        
        return response()->json($cart);
    }
    
    

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'product_id' => 'required|exists:products,id',
    //         'quantity' => 'integer|min:1|max:99'
    //     ]);

    //     $sessionId = session()->getId();
    //     session(['cart_session_id' => $sessionId]);
        
    //     // ✅ Cart find/create
    //     $cart = Cart::firstOrCreate(
    //         ['session_id' => $sessionId],
    //         ['user_id' => null]
    //     );

    //     $product = Product::findOrFail($request->product_id);
    //     $addQty = (int) ($request->quantity ?? 1);

    //     // ✅ Low stock notification
    //     if ($product->stock_quantity <= 3 && $product->stock_quantity > 0) {
    //         SendLowStockNotification::dispatch($product);
    //     }

    //     // ✅ Find existing item or create new
    //     $cartItem = CartItem::where('cart_id', $cart->id)
    //                        ->where('product_id', $product->id)
    //                        ->first();

    //     if ($cartItem) {
    //         // EXISTING ITEM → UPDATE QUANTITY
    //         $newQty = $cartItem->quantity + $addQty;
            
    //         // Stock check
    //         if ($product->stock_quantity < $newQty) {
    //             return response()->json([
    //                 'error' => "Stock kam hai! Sirf {$product->stock_quantity} available"
    //             ], 422);
    //         }
            
    //         $cartItem->update([
    //             'quantity' => $newQty,
    //             'unit_price' => $product->price
    //         ]);
            
    //         $message = "Quantity updated! ({$cartItem->quantity} → {$newQty})";
            
    //     } else {
    //         // NEW ITEM
    //         if ($product->stock_quantity < $addQty) {
    //             return response()->json([
    //                 'error' => "Stock kam hai! Sirf {$product->stock_quantity} available"
    //             ], 422);
    //         }
            
    //         $cartItem = CartItem::create([
    //             'cart_id' => $cart->id,
    //             'product_id' => $product->id,
    //             'quantity' => $addQty,
    //             'unit_price' => $product->price
    //         ]);
            
    //         $message = '✅ Product added to cart!';
    //     }

    //     // ✅ DECREMENT STOCK
    //     $product->decrement('stock_quantity', $addQty);

    //     return response()->json([
    //         'message' => $message,
    //         'item' => $cartItem->load('product'),
    //         'cart_id' => $cart->id,
    //         'stock_remaining' => $product->fresh()->stock_quantity,
    //         'total_items' => CartItem::where('cart_id', $cart->id)->count()
    //     ]);
    // }

public function store(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'quantity' => 'integer|min:1|max:99'
    ]);

    $userId = auth()->id();
    $sessionId = session()->getId();
    
    // ✅ PRIORITY: User cart > Session cart
    if ($userId) {
        // LOGGED IN USER
        $cart = Cart::firstOrCreate(
            ['user_id' => $userId],
            ['session_id' => null]
        );
        
        // MERGE old session cart to user cart (if exists)
        if (session('cart_session_id')) {
            $this->mergeSessionToUserCart($userId, session('cart_session_id'));
            session()->forget('cart_session_id');
        }
    } else {
        // GUEST USER
        $cart = Cart::firstOrCreate(
            ['session_id' => $sessionId],
            ['user_id' => null]
        );
        session(['cart_session_id' => $sessionId]);
    }

    $product = Product::findOrFail($request->product_id);
    $addQty = (int) ($request->quantity ?? 1);

    // ✅ Low stock notification
    if ($product->stock_quantity <= 3 && $product->stock_quantity > 0) {
        SendLowStockNotification::dispatch($product);
    }

    // ✅ Stock check
    if ($product->stock_quantity < $addQty) {
        return response()->json([
            'error' => "Stock insufficient! Only {$product->stock_quantity} available"
        ], 422);
    }

    // ✅ Find existing item or create new
    $cartItem = CartItem::where('cart_id', $cart->id)
                       ->where('product_id', $product->id)
                       ->first();

    if ($cartItem) {
        // UPDATE EXISTING
        $newQty = $cartItem->quantity + $addQty;
        if ($product->stock_quantity < $newQty) {
            return response()->json([
                'error' => "Cannot add more! Max stock: {$product->stock_quantity}"
            ], 422);
        }
        
        $cartItem->update([
            'quantity' => $newQty,
            'unit_price' => $product->price
        ]);
        $message = "Quantity updated to {$newQty}";
    } else {
        // NEW ITEM
        $cartItem = CartItem::create([
            'cart_id' => $cart->id,
            'product_id' => $product->id,
            'quantity' => $addQty,
            'unit_price' => $product->price
        ]);
        $message = '✅ Added to cart!';
    }

    // ✅ DECREMENT STOCK
    $product->decrement('stock_quantity', $addQty);

    return response()->json([
        'message' => $message,
        'cart_id' => $cart->id,
        'cart_type' => $userId ? 'user' : 'session',
        'item' => $cartItem->load('product'),
        'stock_remaining' => $product->fresh()->stock_quantity,
        'total_items' => CartItem::where('cart_id', $cart->id)->count()
    ]);
}

private function mergeSessionToUserCart($userId, $sessionId)
{
    $sessionCart = Cart::where('session_id', $sessionId)->first();
    if (!$sessionCart) return;
    
    $userCart = Cart::where('user_id', $userId)->first();
    
    foreach ($sessionCart->items as $item) {
        CartItem::updateOrCreate(
            [
                'cart_id' => $userCart->id,
                'product_id' => $item->product_id
            ],
            [
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price
            ]
        );
    }
    
    // Clear session cart items
    $sessionCart->items()->delete();
}

public function show()
{
    $userId = auth()->id();
    $sessionId = session('cart_session_id') ?? session()->getId();
    $allItems = collect();

    $cart = $userId 
        ? Cart::where('user_id', $userId)->with('items.product')->first()
        : Cart::where('session_id', $sessionId)->with('items.product')->first();
    
    return response()->json([
        'items' => $cart ? $cart->items : [],
        'cart_type' => $userId ? 'user+session' : 'session',
        'session_id' => $sessionId  ,
        'total_items' => $allItems->count() 
    ]);
} 


public function update(Request $request, CartItem $item)
    {
        $request->validate(['quantity' => 'required|integer|min:1|max:99']);
        
        $product = $item->product;
        if ($request->quantity > $product->stock_quantity) {
            return response()->json(['error' => 'Insufficient stock'], 422);
        }
        
        $item->update(['quantity' => $request->quantity]);
        return response()->json(['message' => 'Updated']);
    }

    public function destroy(CartItem $item)
    {
        // ✅ Stock return karo jab item remove ho
        $product = $item->product;
        $product->increment('stock_quantity', $item->quantity);
        
        $item->delete();
        return response()->json(['message' => 'Item removed']);
    }
}
