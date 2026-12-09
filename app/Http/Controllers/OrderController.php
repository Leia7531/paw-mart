<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        // Fetch the orders for the authenticated user
        $orders = Order::with(['orderItems.product', 'shippingAddress'])
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();
        // Pass the orders to the view
        return view('posts.ordershistory', compact('orders'));
    }

    public function show($id)
    {
        // Fetch the order details
        $order = Order::with(['orderItems.product', 'shippingAddress'])
            ->where('user_id', auth()->id())
            ->where('id', $id)
            ->firstOrFail();
        // Pass the order details to the view
        return view('posts.single-order', compact('order'));
    }
}
