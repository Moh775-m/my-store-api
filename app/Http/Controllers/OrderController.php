<?php
namespace App\Http\Controllers;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index() { return Order::latest()->get(); }
    public function store(Request $request) {
        $order = Order::create([
            'customer_name' => $request->customer_name,
            'phone' => $request->phone,
            'total' => $request->total,
            'items' => $request->items,
        ]);
        return response()->json($order, 201);
    }
}
