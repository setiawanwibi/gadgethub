<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function myOrders()
    {
        $orders = auth()->user()->orders()->latest()->get();
        return view('user.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with('user', 'items.product')
                      ->where('user_id', auth()->id())
                      ->findOrFail($id);

        return view('user.orders.show', compact('order'));
    }
}
