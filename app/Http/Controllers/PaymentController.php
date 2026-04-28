<?php

namespace App\Http\Controllers;

use App\Models\Orders;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index()
{
    $payments = Payment::with('order')->latest()->get();
    
    // Fetch only orders that are NOT marked as 'Completed' 
    // This prevents paying for the same order twice
    $unpaidOrders = \App\Models\Orders::where('status', '!=', 'Completed')->get();

    return view('payments.index', compact('payments', 'unpaidOrders'));
}

    public function store(Request $request)
    {
        $request->validate([
            'order_id'       => 'required|exists:salon_orders,id',
            'payment_method' => 'required|string',
            'amount'         => 'required|numeric|min:0',
            'transaction_id' => 'nullable|string|unique:salon_payments,transaction_id',
        ]);

        DB::transaction(function () use ($request) {
            // 1. Create the Payment Record
            Payment::create([
                'order_id'       => $request->order_id,
                'amount'         => $request->amount,
                'payment_method' => $request->payment_method,
                'transaction_id' => $request->transaction_id,
                'paid_at'        => now(),
            ]);

            // 2. Update the Order status
            // Using findOrFail ensures we don't try to update a null object
            $order = Orders::findOrFail($request->order_id);
            $order->update(['status' => 'Completed']);
        });

        return redirect()->route('payments.index')->with('success', 'Payment successful and order closed!');
    }
}