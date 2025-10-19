<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $order = Order::create([
            'user_id' => $request->user_id,
            'total' => $request->total,
            'status' => 'pending'
        ]);

        foreach ($request->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'meal_id' => $item['meal_id'],
                'quantity' => $item['quantity']
            ]);
        }

        return response()->json($order->load('items'), 201);
    }

    public function index()
    {
        return response()->json(Order::with('items')->get());
    }
}
