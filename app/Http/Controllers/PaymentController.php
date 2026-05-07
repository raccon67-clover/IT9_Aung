<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('order')->latest()->paginate(10);

        return view('Payment.index', compact('payments'));
    }

    public function create(Request $request)
    {
        $order = Order::with('shoe')->findOrFail($request->order_id);

        return view('Payment.create', compact('order'));
    }

    public function store(Request $request)
    {
        $request->validate([
        'order_id'        => 'required|exists:orders,id',
        'status'          => 'required|in:Paid,Partial,Unpaid',
        'amount_paid'     => 'nullable|numeric|min:0',
        'payment_method'  => 'nullable|string|max:255',
    ]);

    $order = Order::findOrFail($request->order_id);

    if ($request->status === 'Paid') {
        $amountPaid = $order->total_cost;
        $balance = 0;
    } elseif ($request->status === 'Unpaid') {
        $amountPaid = 0;
        $balance = $order->total_cost;
    } else {
        $amountPaid = $request->amount_paid ?? 0;
        $balance = $order->total_cost - $amountPaid;

        if ($amountPaid <= 0 || $amountPaid >= $order->total_cost) {
            return back()->withErrors([
                'amount_paid' => 'Partial amount must be greater than 0 and less than the total cost.',
            ])->withInput();
        }
    }

    Payment::create([
        'order_id'        => $order->id,
        'amount_paid'     => $amountPaid,
        'balance'         => $balance,
        'status'          => $request->status,
        'payment_method'  => $request->payment_method,
    ]);

    return redirect()->route('payments.index')->with('success', 'Payment recorded successfully.');
    }
}
