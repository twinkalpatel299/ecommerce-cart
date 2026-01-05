<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SendDailySalesReport extends Command
{
    protected $signature = 'report:daily-sales';
    
    public function handle()
    {
        $todaySales = Order::whereDate('created_at', today())
            ->with('items.product')
            ->get()
            ->flatMap->items
            ->groupBy('product_id')
            ->map(function ($items, $productId) {
                $product = Product::find($productId);
                $totalQty = $items->sum('quantity');
                $totalRevenue = $items->sum(fn($item) => $item->quantity * $item->unit_price);
                return ['product' => $product, 'quantity' => $totalQty, 'revenue' => $totalRevenue];
            });
        
        Mail::to('admin@ecommerce.com')->send(new DailySalesReportMail($todaySales));
    }
}

