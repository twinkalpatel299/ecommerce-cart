<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendLowStockNotification implements ShouldQueue
{
    public $product;
    
    public function __construct(Product $product)
    {
        $this->product = $product;
    }
    
    public function handle()
    {
        Mail::to('admin@ecommerce.com')->send(new LowStockMail($this->product));
    }
}
