<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Shoe;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('shoe')->latest()->paginate(10);

        return view('Order.index', compact('orders'));
    }

    public function create()
    {
        $shoes = Shoe::orderBy('name')->get();

        return view('Order.create', compact('shoes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'shoe_id'       => 'required|exists:shoes,id',
            'quantity'      => 'required|integer|min:1',
            'status'        => 'required|in:Pending,Shipped,Delivered',
        ]);

        $shoe = Shoe::findOrFail($request->shoe_id);

        $totalCost = $request->quantity * $shoe->price;

        Order::create([
            'customer_name' => $request->customer_name,
            'shoe_id'       => $shoe->id,
            'quantity'      => $request->quantity,
            'total_cost'    => $totalCost,
            'status'        => $request->status,
        ]);

        return redirect()->route('orders.index')->with('success', 'Order created successfully.');
    }

    public function edit(Order $order)
    {
        $shoes = Shoe::orderBy('name')->get();

        return view('Order.edit', compact('order', 'shoes'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'shoe_id'       => 'required|exists:shoes,id',
            'quantity'      => 'required|integer|min:1',
            'status'        => 'required|in:Pending,Shipped,Delivered',
        ]);

        $shoe = Shoe::findOrFail($request->shoe_id);

        $totalCost = $request->quantity * $shoe->price;

        $order->update([
            'customer_name' => $request->customer_name,
            'shoe_id'       => $shoe->id,
            'quantity'      => $request->quantity,
            'total_cost'    => $totalCost,
            'status'        => $request->status,
        ]);

        return redirect()->route('orders.index')->with('success', 'Order updated successfully.');
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Order deleted successfully.');
    }
}
