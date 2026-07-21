<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $revenue = Order::where('status', '!=', 'cancelled')->sum('total');

        return view('admin.dashboard', [
            'stats' => [
                'products' => Product::count(),
                'categories' => Category::count(),
                'orders' => Order::count(),
                'revenue' => $revenue,
                'pendingOrders' => Order::where('status', 'pending')->count(),
                'lowStock' => Product::where('stock', '<', 15)->count(),
            ],
            'recentOrders' => Order::latest()->take(6)->get(),
            'lowStockProducts' => Product::with('category')->where('stock', '<', 15)->orderBy('stock')->take(5)->get(),
        ]);
    }
}
