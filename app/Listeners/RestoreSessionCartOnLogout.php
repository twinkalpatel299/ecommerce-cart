<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Models\Cart;
use App\Models\CartItem;

class RestoreSessionCartOnLogout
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
        $sessionId = session()->getId();
        
        // Find user cart
        $userCart = Cart::where('user_id', $user->id)->first();
        if (!$userCart) return;
        
        // Create/find session cart
        $sessionCart = Cart::firstOrCreate(
            ['session_id' => $sessionId],
            ['user_id' => null]
        );

        // Move items back to session cart
        foreach ($userCart->items as $item) {
            CartItem::updateOrCreate(
                [
                    'cart_id' => $sessionCart->id,
                    'product_id' => $item->product_id
                ],
                [
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price
                ]
            );
        }
        
        // Clear user cart items
        $userCart->items()->delete();
        
        session(['cart_session_id' => $sessionId]);
        
        \Log::info('Session Cart Restored', [
            'user_id' => $user->id,
            'session_cart_id' => $sessionCart->id
        ]);
    }
}
