<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends  Controller
{
    public function index()
    {
        return Product::select('id', 'name', 'price', 'stock_quantity')->get();
    }
}

