<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
public function index()
{
    $totalProducts = Product::count();
    $totalStocks   = Product::sum('stock');
    $totalUsers    = User::count();
    $totalPurchases = Order::sum('total_price');

    $latestOrder = Order::with('product', 'user')
                        ->latest()
                        ->first();

    return view('admin.dashboard', compact(
        'totalProducts',
        'totalStocks',
        'totalUsers',
        'totalPurchases',
        'latestOrder' 
    ));
}
}
