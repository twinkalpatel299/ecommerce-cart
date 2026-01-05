<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Models\Cart;
use App\Models\CartItem;


class MergeCartOnLogin
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        $user = $event->user;
        $sessionId = session('cart_session_id') ?? session()->getId();
        
        // Find session cart
        $sessionCart = Cart::where('session_id', $sessionId)->first();
        if (!$sessionCart || $sessionCart->user_id) {
            return; // No session cart or already merged
        }
        
        // Find/create user cart
        $userCart = Cart::firstOrCreate(
            ['user_id' => $user->id],
            ['session_id' => null]

        );
        
        // Merge items from session cart to user cart
        foreach ($sessionCart->items as $item) {
            CartItem::updateOrCreate(
                [
                    'cart_id' => $userCart->id,
                    'product_id' => $item->product_id
                ],
                [
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price ?? $item->product->price
                ]
            );
        }
        
        // Clear session cart items
        $sessionCart->items()->delete();
        
        // Store user cart session for future
        session(['cart_session_id' => $userCart->session_id ?? $sessionId]);
        
        \Log::info('Cart Merged Successfully', [
            'user_id' => $user->id,
            'user_cart_id' => $userCart->id,
            'merged_items' => $sessionCart->items()->count()
        ]);
    }
}
