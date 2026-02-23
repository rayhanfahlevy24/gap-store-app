<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class OrderItemController extends Controller
{
    /**
     * Display all products for users
     */
    public function index()
    {
        $products = Product::where('stock', '>', 0)->latest()->get();
        return view('products.index', compact('products'));
    }

    /**
     * Get product details (for AJAX)
     */
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return response()->json($product);
    }
}
